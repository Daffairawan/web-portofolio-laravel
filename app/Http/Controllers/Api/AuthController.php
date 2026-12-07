<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseApiController
{
    /**
     * POST /api/login
     * Autentikasi admin dan menerbitkan Personal Access Token (Laravel Sanctum).
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->sendError(
                'Validasi login gagal.',
                422,
                $validator->errors()->toArray()
            );
        }

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->sendError('Email atau kata sandi yang Anda masukkan salah.', 401);
        }

        // Terbitkan Sanctum Bearer Token
        $token = $user->createToken('admin-dashboard-token')->plainTextToken;

        return $this->sendResponse([
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 'Login berhasil! Selamat datang di Panel Admin.');
    }

    /**
     * GET /api/me
     * Memverifikasi token aktif dan mengembalikan profil pengguna yang sedang login.
     */
    public function me(Request $request)
    {
        $user = $request->user();

        return $this->sendResponse([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
        ], 'Sesi admin valid.');
    }

    /**
     * POST /api/logout
     * Mencabut (revoke) Personal Access Token yang sedang digunakan.
     */
    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        return $this->sendResponse(null, 'Logout berhasil. Token akses telah dicabut.');
    }
}
