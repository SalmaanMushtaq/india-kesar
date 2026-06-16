<?php

/**
 * India Kesar
 *
 * Built by Eonyx Infotech LLP
 * @link https://eonyx.io
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public static function fromEmail(string $email): ?static
    {
        return static::where('email', strtolower(trim($email)))->first();
    }
}
