<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Cek apakah email dan password yang dikirim ada di database
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Jika Cocok, buatkan KUNCI TOKEN
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Menciptakan token rahasia dari Sanctum
            $token = $user->createToken('TokenSIAKAD')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'Login Berhasil',
                'token' => $token // <--- Ini adalah kuncinya!
            ], 200);
        }

        // 3. Jika Salah, tolak aksesnya
        return response()->json([
            'status' => 'failed',
            'message' => 'Email atau Password salah'
        ], 401);
    }
}