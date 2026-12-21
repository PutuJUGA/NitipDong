<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * POST /api/login (Public)
     * Verifikasi kredensial & terbitkan JWT access token.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        return response()->json([
            'status'       => 'success',
            'message'      => 'Login berhasil.',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'user'         => auth('api')->user(),
        ], 200);
    }

    /**
     * POST /api/register (Public)
     * Registrasi akun baru dan langsung terbitkan JWT access token.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.max'          => 'Nama lengkap maksimal 100 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah terdaftar, silakan login.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Registrasi berhasil.',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'user'         => $user,
        ], 201);
    }

    /**
     * GET /api/me (Protected)
     * Mengembalikan profil user yang sedang login berdasarkan token JWT.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => auth('api')->user(),
        ], 200);
    }

    /**
     * POST /api/logout (Protected)
     * Meng-invalidate token JWT aktif.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil, token JWT telah di-invalidate.',
        ], 200);
    }
}
