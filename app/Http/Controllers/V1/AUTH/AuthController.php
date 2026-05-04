<?php

namespace App\Http\Controllers\V1\AUTH;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string|max:150',
                'password' => 'required|string|min:2'
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Akun tidak ditemukan. Pastikan username benar'
                ], 404);
            }

            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'message' => 'Kata sandi yang dimasukkan salah'
                ], 401);
            }

            $data = [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ];

            $token = JWTAuth::claims($data)->fromUser($user);

            return response()->json([
                'token' => $token
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }

    public function me()
    {
        try {
            $user = auth()->guard('api')->user();
            if (!$user) {
                return response()->json([
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            $data = User::where('id', $user->id)->first();

            return response()->json([
                'data' => $data
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }


    public function register(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|max:150',
                'name' => 'required|string|max:150',
                'password' => 'required|string|min:6|confirmed',
                'role' => 'required|string|in:admin,member'
            ]);

            if (User::where('email', $request->email)->exists()) {
                return response()->json([
                    'message' => 'Email sudah terdaftar'
                ], 422);
            }

            $data = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'name' => $request->name,
                'role' => $request->input('role', 'member'),
            ]);

            return response()->json([
                'data' => $data
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }

    public function logout()
    {
        try {
            auth()->guard('api')->logout();
            return response()->json([
                'message' => 'Berhasil keluar'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }
}
