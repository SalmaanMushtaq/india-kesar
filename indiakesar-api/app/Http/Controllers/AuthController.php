<?php

/**
 * India Kesar
 *
 * Built by Eonyx Infotech LLP
 * @link https://eonyx.io
 */

namespace App\Http\Controllers;

use App\Http\Resources\AdminResource;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * @group Authentication
 */
class AuthController extends Controller
{
    private const TOKEN_NAME = 'admin-main';

    // ─── Sign In ──────────────────────────────────────────────────────────────

    /**
     * Sign In
     *
     * @unauthenticated
     */
    public function signIn(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Please enter your email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $admin = Admin::fromEmail($request->email);

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return $this->error('Invalid credentials.', 401);
        }

        return $this->success([
            'token' => $admin->createToken(self::TOKEN_NAME)->plainTextToken,
            'me' => new AdminResource($admin),
        ]);
    }

    // ─── Sign Out ─────────────────────────────────────────────────────────────

    /**
     * Sign Out
     */
    public function signOut(Request $request): JsonResponse
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return $this->success();
    }

    // ─── Me ───────────────────────────────────────────────────────────────────

    /**
     * Get authenticated admin
     */
    public function me(Request $request): JsonResponse
    {
        return $this->success([
            'me' => new AdminResource($request->user()),
        ]);
    }

    // ─── Change Password ──────────────────────────────────────────────────────

    /**
     * Change Password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'Please enter your current password.',
            'password.required' => 'Please choose a new password.',
        ]);

        /** @var Admin $admin */
        $admin = $request->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return $this->error('Current password is incorrect.', 403);
        }

        $admin->password = $request->password;
        $admin->save();

        // Revoke all tokens so other sessions are logged out
        $admin->tokens()->delete();

        return $this->success([
            'token' => $admin->createToken(self::TOKEN_NAME)->plainTextToken,
            'me' => new AdminResource($admin),
        ]);
    }
}
