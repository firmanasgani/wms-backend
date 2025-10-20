<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller{
    public function login(Request $req) {
        $req->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $req->email)->first();
        if(!$user) {
            return response()->json([
                'message' => 'User not found. Please check your email address.'
            ], 401);
        }

        if(!Hash::check($req->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'success',
            'message' => 'User logged in successfully.',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]
        ]);
    }

    public function logout(Request $req) {
        $req->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'User logged out successfully.'
        ]);
    }

    public function profile(Request $req) {
        return response()->json([
            'status' => 'success',
            'data' => [
                "user" => $req->user()
            ],
        ]);
    }
}
