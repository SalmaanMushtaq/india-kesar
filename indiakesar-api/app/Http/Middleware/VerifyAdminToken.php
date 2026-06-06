<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class VerifyAdminToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Retrieve token from Cookie
        $token = $request->cookie('admin_token');

        if (empty($token)) {
            // Also check Authorization header as a fallback (useful for testing or mobile integration)
            $authHeader = $request->header('Authorization');
            if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                $token = $matches[1];
            }
        }

        if (empty($token)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Admin token missing'
            ], 401);
        }

        // 2. Decode the JWT token
        try {
            $jwtSecret = config('app.jwt_secret');
            
            // Firebase JWT decode takes a token and a Key object
            $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
            
            // Merge decoded info into request attributes so controllers can access it
            $request->attributes->set('admin_user', $decoded);

            return $next($request);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Invalid or expired token: ' . $e->getMessage()
            ], 401);
        }
    }
}
