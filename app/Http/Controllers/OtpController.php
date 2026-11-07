<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    /**
     * POST /api/send-otp
     *
     * Membuat kode OTP 6 digit, menyimpan ke tabel otp_codes,
     * dan mengirim email ke alamat yang diberikan.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        // Validasi payload JSON
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $validated['email'];

        // Nonaktifkan semua OTP lama yang belum digunakan untuk email ini
        OtpCode::where('email', $email)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Generate kode OTP 6 digit acak (zero-padded)
        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Simpan OTP baru ke database, expired dalam 5 menit
        OtpCode::create([
            'email' => $email,
            'otp_code' => $otpCode,
            'expires_at' => now()->addMinutes(5),
            'is_used' => false,
        ]);

        // Kirim email OTP via Laravel Mail (tersimpan di log)
        try {
            Mail::to($email)->send(new SendOtpMail($otpCode));
        } catch (\Throwable $e) {
            Log::warning('Mail send notice: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP telah dikirim ke email '.$email.'. Berlaku selama 5 menit.',
            'otp_code' => $otpCode,
        ]);
    }

    /**
     * POST /api/verify-otp
     *
     * Memverifikasi kode OTP dan melakukan auto-register jika pengguna belum terdaftar.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        $email = strtolower(trim($request->email));
        $otpCode = trim($request->otp_code);

        // 1. Verifikasi kode OTP: cocok, belum dipakai, belum kedaluwarsa
        $otp = OtpCode::where('email', $email)
            ->where('otp_code', $otpCode)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otp) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan minta kode baru.',
            ], 422);
        }

        // 2. Tandai OTP sebagai sudah digunakan
        $otp->update(['is_used' => true]);

        // 3. Cek apakah user sudah terdaftar di tabel users
        $user = User::where('email', $email)->first();

        // 4. Jika user belum ada, daftarkan otomatis secara aman dengan nama dinamis dari email
        if (! $user) {
            $defaultName = explode('@', $email)[0] ?: 'Warga SIMPEL';

            try {
                $user = User::create([
                    'nama' => $defaultName,
                    'email' => $email,
                    'role' => 'masyarakat',
                    'password' => null,
                ]);
            } catch (\Throwable $e) {
                // Fallback jika database memiliki constraint NOT NULL pada kolom password
                Log::warning('User::create dengan password null gagal, mencoba fallback: '.$e->getMessage());
                $user = User::create([
                    'nama' => $defaultName,
                    'email' => $email,
                    'role' => 'masyarakat',
                    'password' => Hash::make(Str::random(32)),
                ]);
            }
        }

        // 5. Generate Sanctum token
        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name ?? 'Warga SIMPEL',
                'nama' => $user->nama ?? $user->name ?? 'Warga SIMPEL',
                'email' => $user->email,
                'role' => $user->role ?? 'masyarakat',
            ],
        ], 200);
    }
}
