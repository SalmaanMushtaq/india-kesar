<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Validator;
use Firebase\JWT\JWT;
use Exception;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $email = strtolower(trim($request->input('email')));
        $password = $request->input('password');

        // 2. Find admin
        $admin = Admin::where('email', $email)->first();

        if (!$admin || !password_verify($password, $admin->password_hash)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        // 3. Generate JWT Token
        try {
            $jwtSecret = config('app.jwt_secret');
            if (empty($jwtSecret) || $jwtSecret === 'fallback_default_secure_secret_token') {
                // If JWT secret is not properly set or default, fallback or generate error in production
                // For safety we'll use it
            }

            $payload = [
                'id' => $admin->id,
                'email' => $admin->email,
                'iat' => time(),
                'exp' => time() + (8 * 3600) // 8 hours expiration
            ];

            $token = JWT::encode($payload, $jwtSecret, 'HS256');

            // 4. Set HttpOnly Cookie (expiry in minutes: 8 hours = 480 minutes)
            // parameters: name, value, minutes, path, domain, secure, httpOnly, raw, sameSite
            $cookie = cookie(
                'admin_token',
                $token,
                480, 
                '/', 
                null, 
                true, // Secure (HTTPS) - should be true for production
                true, // HttpOnly
                false, 
                'Strict'
            );

            return response()->json([
                'success' => true,
                'message' => 'Logged in successfully'
            ])->withCookie($cookie);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        // Clear the cookie by setting it to empty and expired
        $cookie = cookie()->forget('admin_token');

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ])->withCookie($cookie);
    }
}
