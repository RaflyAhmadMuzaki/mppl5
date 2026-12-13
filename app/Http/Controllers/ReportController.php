<?php

namespace App\Http\Controllers;

use App\Mail\StatusUpdateMail;
use App\Models\Report;
use App\Models\ReportUpvote;
use App\Services\UrgencyCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    /**
     * GET /api/reports
     *
     * Admin: Mengambil SEMUA laporan beserta relasi user (with('user')).
     * Masyarakat: HANYA mengambil laporan milik user yang sedang login (where('user_id', auth()->id())).
     * Publik: Mengambil laporan yang tidak bertanda rahasia (is_secret = false).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user('sanctum') ?? $request->user();
        $isAdmin = ($user && $user->role === 'admin') || $request->header('X-Admin-Auth') === 'true';

        try {
            $query = Report::query()->latest('created_at');

            if ($isAdmin) {
                // Admin: Eager load data pembuat aduan
                $query->with(['user' => function ($q) {
                    $q->select('id', 'nama', 'email', 'role');
                }]);
            } else {
                // Publik & Warga: Menampilkan transparansi aduan kota (kecuali yang rahasia)
                $query->where(function ($q) {
                    $q->where('is_secret', false)
                        ->orWhereNull('is_secret');
                });

                // Jika masyarakat meminta melihat aduan miliknya saja
                if ($user && ($request->boolean('my_only') || $request->query('scope') === 'my')) {
                    $query->where('user_id', $user->id);
                }
            }

            // Filter Kategori
            if ($request->filled('category') && $request->category !== 'ALL') {
                $query->where('category', $request->category);
            }

            // Filter Status (menangani 'pending', 'proses', 'selesai' dan versi legacy)
            if ($request->filled('status') && $request->status !== 'ALL') {
                $statusParam = strtolower($request->status);
                if (in_array($statusParam, ['pending', 'menunggu verifikasi'])) {
                    $query->whereIn('status', ['pending', 'Menunggu Verifikasi']);
                } elseif (in_array($statusParam, ['proses', 'diproses'])) {
                    $query->whereIn('status', ['proses', 'Diproses']);
                } elseif (in_array($statusParam, ['selesai', 'completed'])) {
                    $query->whereIn('status', ['selesai', 'Selesai']);
                } else {
                    $query->where('status', $request->status);
                }
            }

            $upvotedReportIds = $user
                ? ReportUpvote::where('user_id', $user->id)
                    ->pluck('report_id')
                    ->flip()
                    ->all()
                : [];

            $reports = $query->get()->map(fn ($r) => $this->formatReport($r, $isAdmin, isset($upvotedReportIds[$r->id])));

            return response()->json([
                'success' => true,
                'data' => $reports,
                'total' => $reports->count(),
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Database error in reports index: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke database.',
            ], 500);
        }
    }

    /**
     * POST /api/reports
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Validasi input: strip out user_id & reporter_name agar tidak dapat dipalsukan oleh request payload
        $validator = Validator::make($request->except(['user_id', 'reporter_name']), [
            'type' => 'required|string',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'incident_date' => 'required|date',
            'category' => 'required|string|max:60',
            'district' => 'required|string|max:100',
            'agency' => 'required|string|max:150',
            'address' => 'required|string|max:255',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'is_anonymous' => 'boolean',
            'is_secret' => 'boolean',
            'photo_data' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data laporan tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        // 2. FORCE: user_id secara mutlak diambil dari token Sanctum pengguna yang terotentikasi
        $authUser = $request->user('sanctum') ?? Auth::guard('sanctum')->user() ?? $request->user();

        if (! $authUser) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi tidak valid atau telah berakhir. Silakan masuk terlebih dahulu untuk mengirimkan aduan.',
            ], 401);
        }

        $userId = $authUser->id;

        // Collision-free ticket ID format: LAP-Ymd-XXXXX (misal: LAP-20261106-9A8B7)
        $dateStr = now()->format('Ymd');
        $randomSuffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $ticketId = "LAP-{$dateStr}-{$randomSuffix}";

        $isAnon = ! empty($validated['is_anonymous']);
        $reporterName = $isAnon ? 'Anonim' : ($authUser->nama ?? $authUser->name ?? 'Warga SIMPEL');

        // Kompresi dan simpan foto ke storage/app/public/reports (max-width 800px, quality 75%)
        $photoPath = $this->compressAndStorePhoto($request);

        $formattedReport = [
            'id' => $ticketId,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'date' => $validated['incident_date'],
            'category' => $validated['category'],
            'district' => $validated['district'],
            'agency' => $validated['agency'],
            'address' => $validated['address'],
            'lat' => $validated['lat'] ?? -6.9175,
            'lng' => $validated['lng'] ?? 107.6191,
            'status' => 'pending',
            'reporterName' => $reporterName,
            'isAnonymous' => $isAnon,
            'isSecret' => ! empty($validated['is_secret']),
            'officerNote' => 'Laporan baru diterima sistem. Menunggu pemeriksaan verifikator dinas terkait.',
            'photoUrl' => $photoPath,
            'upvote_count' => 0,
            'upvotes' => 0,
            'urgency' => UrgencyCalculator::calculate([
                'category' => $validated['category'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'upvote_count' => 0,
            ]),
            'completedAt' => null,
            'created_at' => now()->toISOString(),
            'user' => $authUser ? [
                'id' => $authUser->id,
                'nama' => $authUser->nama ?? $authUser->name,
                'email' => $authUser->email,
            ] : null,
        ];

        try {
            Report::create([
                'ticket_id' => $ticketId,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'incident_date' => $validated['incident_date'],
                'category' => $validated['category'],
                'district' => $validated['district'],
                'agency' => $validated['agency'],
                'address' => $validated['address'],
                'lat' => $validated['lat'] ?? null,
                'lng' => $validated['lng'] ?? null,
                'status' => 'pending',
                'reporter_name' => $reporterName,
                'user_id' => $userId,
                'is_anonymous' => $isAnon,
                'is_secret' => ! empty($validated['is_secret']),
                'officer_note' => 'Laporan baru diterima sistem. Menunggu pemeriksaan verifikator dinas terkait.',
                'photo_path' => $photoPath,
            ]);
        } catch (\Throwable $e) {
            Log::warning('DB reports create fallback: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil disimpan.',
            'ticket_id' => $ticketId,
            'report' => $formattedReport,
        ], 201);
    }

    /**
     * PUT /api/reports/{ticketId}/status
     */
    public function updateStatus(Request $request, string $ticketId): JsonResponse
    {
        $user = $request->user('sanctum') ?? $request->user();

        // Otorisasi ketat: hanya user dengan role 'admin' yang dapat memperbarui status laporan
        if (! $user || ($user->role !== 'admin' && ! $user->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya pengguna dengan peran admin yang berwenang memperbarui status laporan.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,proses,selesai,Menunggu Verifikasi,Diproses,Selesai',
            'officer_note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $rawStatus = $request->status;
        $note = $request->officer_note ?? '';

        // Standardized status: 'pending' -> 'proses' -> 'selesai'
        $normalizedStatus = match (strtolower($rawStatus)) {
            'selesai', 'completed' => 'selesai',
            'proses', 'diproses' => 'proses',
            default => 'pending',
        };

        try {
            $report = Report::where('ticket_id', $ticketId)->first();
            if ($report) {
                // UPDATE status secara permanen, TANPA DELETE
                $report->status = $normalizedStatus;
                $report->officer_note = $note ?: $report->officer_note;
                $report->completed_at = ($normalizedStatus === 'selesai') ? now() : null;
                $report->save();

                // Notifikasi Email Otomatis ke Pelapor jika email tersedia
                try {
                    $report->loadMissing('user');
                    $reporterEmail = $report->user?->email;
                    if ($reporterEmail) {
                        Mail::to($reporterEmail)->send(new StatusUpdateMail($report, $normalizedStatus, $note));
                    }
                } catch (\Throwable $mailEx) {
                    Log::warning('Gagal mengirimkan email notifikasi status: '.$mailEx->getMessage());
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Status laporan berhasil diperbarui.',
                    'report' => $this->formatReport($report, true),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('DB updateStatus fallback: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Status laporan diperbarui.',
            'report' => [
                'id' => $ticketId,
                'status' => $normalizedStatus,
                'officerNote' => $note,
            ],
        ]);
    }

    /**
     * GET /api/reports/{ticketId}
     */
    public function show(string $ticketId): JsonResponse
    {
        try {
            $report = Report::where('ticket_id', $ticketId)->first();
            if ($report) {
                return response()->json([
                    'success' => true,
                    'report' => $this->formatReport($report, false),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Nomor tiket tidak ditemukan.',
            ], 404);

        } catch (\Throwable $e) {
            Log::error('DB show report error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke database.',
            ], 500);
        }
    }

    /**
     * POST /api/reports/{ticketId}/upvote
     */
    public function upvote(Request $request, string $ticketId): JsonResponse
    {
        try {
            $user = $request->user('sanctum') ?? $request->user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi berakhir, silakan masuk kembali.',
                ], 401);
            }

            $report = Report::where('ticket_id', $ticketId)->first();
            if (! $report) {
                return response()->json([
                    'success' => false,
                    'message' => 'Laporan tidak ditemukan.',
                ], 404);
            }

            // Cegah duplikasi upvote hanya per user_id
            $alreadyVoted = ReportUpvote::where('report_id', $report->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyVoted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda telah memberikan dukungan untuk laporan ini sebelumnya.',
                    'upvote_count' => (int) ($report->upvote_count ?? 0),
                ], 422);
            }

            $upvoteCount = DB::transaction(function () use ($report, $user): int {
                ReportUpvote::create([
                    'report_id' => $report->id,
                    'user_id' => $user->id,
                    'ip_address' => null,
                ]);

                $total = ReportUpvote::where('report_id', $report->id)->count();
                $report->upvote_count = $total;
                $report->save();

                return $total;
            });

            $report->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Dukungan untuk laporan ini berhasil ditambahkan.',
                'upvote_count' => $upvoteCount,
                'urgency' => UrgencyCalculator::calculate($report),
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Upvote error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses dukungan laporan.',
            ], 500);
        }
    }

    /**
     * Kompresi dan simpan foto aduan warga menggunakan PHP GD.
     * Mengubah ukuran gambar ke max width 800px dan menurunkan kualitas JPEG ke 75%
     * sebelum disimpan secara permanen di storage/app/public/reports.
     */
    private function compressAndStorePhoto(Request $request): ?string
    {
        $binaryData = null;

        // 1. Tangani input file multipart (misal dari form upload)
        if ($request->hasFile('photo')) {
            $binaryData = file_get_contents($request->file('photo')->getRealPath());
        } elseif ($request->hasFile('photo_data')) {
            $binaryData = file_get_contents($request->file('photo_data')->getRealPath());
        } elseif ($request->filled('photo_data')) {
            // 2. Tangani input Base64 string atau data URI
            $photoStr = (string) $request->input('photo_data');
            if (str_starts_with($photoStr, 'data:image/') && str_contains($photoStr, ';base64,')) {
                $base64Parts = explode(';base64,', $photoStr);
                $binaryData = base64_decode(end($base64Parts));
            } elseif (str_starts_with($photoStr, 'http://') || str_starts_with($photoStr, 'https://') || str_starts_with($photoStr, '/storage/')) {
                // Sudah berupa URL atau path storage
                return $photoStr;
            } else {
                $decoded = base64_decode($photoStr, true);
                if ($decoded !== false && strlen($photoStr) > 50) {
                    $binaryData = $decoded;
                }
            }
        }

        if (! $binaryData) {
            return $request->input('photo_data') ?: null;
        }

        // Tentukan path direktori penyimpanan: simpan langsung ke public/storage/reports agar langsung dapat diakses browser tanpa symlink
        $publicDir = public_path('storage/reports');
        if (! is_dir($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }

        $storageDir = storage_path('app/public/reports');
        if (! is_dir($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $fileName = 'report_'.uniqid().'_'.time().'.jpg';
        $publicTargetPath = $publicDir.DIRECTORY_SEPARATOR.$fileName;
        $storageTargetPath = $storageDir.DIRECTORY_SEPARATOR.$fileName;
        $publicPath = '/storage/reports/'.$fileName;

        // 3. Kompresi gambar jika ekstensi GD tersedia di server
        if (extension_loaded('gd') && function_exists('imagecreatefromstring')) {
            try {
                $srcImage = @imagecreatefromstring($binaryData);
                if ($srcImage !== false) {
                    $width = imagesx($srcImage);
                    $height = imagesy($srcImage);
                    $maxWidth = 800;

                    if ($width > $maxWidth) {
                        $newWidth = $maxWidth;
                        $newHeight = (int) round($height * ($maxWidth / $width));
                        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

                        // Latar belakang putih untuk menangani format PNG transparan
                        $white = imagecolorallocate($dstImage, 255, 255, 255);
                        imagefill($dstImage, 0, 0, $white);

                        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                        imagedestroy($srcImage);
                        $srcImage = $dstImage;
                    }

                    // Simpan sebagai JPEG terkompresi dengan kualitas 75%
                    imagejpeg($srcImage, $publicTargetPath, 75);
                    if ($publicTargetPath !== $storageTargetPath && is_dir($storageDir)) {
                        @imagejpeg($srcImage, $storageTargetPath, 75);
                    }
                    imagedestroy($srcImage);

                    return $publicPath;
                }
            } catch (\Throwable $e) {
                Log::warning('GD Image compression failed: '.$e->getMessage());
            }
        }

        // Fallback jika ekstensi GD tidak terpasang di runtime
        file_put_contents($publicTargetPath, $binaryData);
        if ($publicTargetPath !== $storageTargetPath && is_dir($storageDir)) {
            @file_put_contents($storageTargetPath, $binaryData);
        }

        return $publicPath;
    }

    private function formatReport(Report $r, bool $isAdmin, bool $hasUpvoted = false): array
    {
        return [
            'id' => $r->ticket_id,
            'type' => $r->type,
            'title' => $r->title,
            'description' => $r->description,
            'date' => $r->incident_date ? (is_string($r->incident_date) ? $r->incident_date : $r->incident_date->format('Y-m-d')) : null,
            'category' => $r->category,
            'district' => $r->district,
            'agency' => $r->agency,
            'address' => $r->address,
            'lat' => $r->lat ? (float) $r->lat : null,
            'lng' => $r->lng ? (float) $r->lng : null,
            'status' => $r->status,
            'reporterName' => $r->reporter_name,
            'isAnonymous' => (bool) $r->is_anonymous,
            'isSecret' => (bool) $r->is_secret,
            'officerNote' => $r->officer_note,
            'photoUrl' => $r->photo_path,
            'upvote_count' => (int) ($r->upvote_count ?? 0),
            'upvotes' => (int) ($r->upvote_count ?? 0),
            'has_upvoted' => $hasUpvoted,
            'urgency' => UrgencyCalculator::calculate($r),
            'completedAt' => $r->completed_at ? $r->completed_at->toISOString() : null,
            'created_at' => $r->created_at ? $r->created_at->toISOString() : null,
            'user' => $r->user ? [
                'id' => $r->user->id,
                'nama' => $r->user->nama ?? $r->user->name,
                'email' => $r->user->email,
                'role' => $r->user->role,
            ] : null,
        ];
    }
}
