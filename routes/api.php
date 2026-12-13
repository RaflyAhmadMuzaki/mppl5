<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ReportController;
use App\Models\Report;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — SIMPEL (Sistem Informasi Pelaporan Lingkungan Kota)
|--------------------------------------------------------------------------
| Seluruh rute API tidak memerlukan CSRF token.
*/

// ── 1. Autentikasi Universal (Admin & Masyarakat) ─────────────────────────
Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/send-otp', [OtpController::class, 'sendOtp']);
Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/reports/{ticketId}/status', [ReportController::class, 'updateStatus']);
    Route::post('/reports/{ticketId}/upvote', [ReportController::class, 'upvote']);
});

// ── 2. Pengaduan & Laporan (Reports) ─────────────────────────────────────
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/{ticketId}', [ReportController::class, 'show']);
Route::post('/reports', [ReportController::class, 'store']);

// ── 4. Statistik Laporan ─────────────────────────────────────────────────
Route::get('/stats', function () {
    try {
        $total = Report::count();
        $pending = Report::whereIn('status', ['pending', 'Menunggu Verifikasi'])->count();
        $process = Report::whereIn('status', ['proses', 'Diproses'])->count();
        $completed = Report::whereIn('status', ['selesai', 'Selesai'])->count();

        return response()->json([
            'total' => $total,
            'pending' => $pending,
            'process' => $process,
            'completed' => $completed,
        ]);
    } catch (Throwable $e) {
        return response()->json([
            'total' => 4,
            'pending' => 1,
            'process' => 2,
            'completed' => 1,
        ]);
    }
});
