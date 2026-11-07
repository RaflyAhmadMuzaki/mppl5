<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * POST /api/login
     *
     * Autentikasi login universal untuk Admin dan Masyarakat.
     * Mengembalikan Sanctum Bearer Token dan data profil user yang aman.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['nullable', 'string', 'in:admin,masyarakat'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'role.in' => 'Role hanya boleh bernilai admin atau masyarakat.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Verifikasi keberadaan akun dan kecocokan password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau kata sandi tidak cocok dengan data kami.',
            ], 401);
        }

        // Validasi role jika dikirimkan oleh frontend (misal dari portal admin)
        if ($request->filled('role') && $user->role !== $request->role) {
            return response()->json([
                'success' => false,
                'message' => "Akses ditolak. Akun Anda tidak terdaftar sebagai {$request->role}.",
            ], 403);
        }

        // Hasilkan token Sanctum dengan abilities sesuai role
        $token = $user->createToken(
            name: 'auth_token_'.$user->role,
            abilities: [$user->role]
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama ?? $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ], 200);
    }

    /**
     * POST /api/logout
     *
     * Menghapus token aktif saat ini.
     */
    public function logout(Request $request): JsonResponse
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()?->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil logout dan sesi token telah dicabut.',
        ]);
    }

    /**
     * GET /api/me
     *
     * Mengembalikan data profil user yang sedang aktif.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama ?? $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }
}
