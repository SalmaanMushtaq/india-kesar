<?php

/**
 * India Kesar
 *
 * Built by Eonyx Infotech LLP
 * @link https://eonyx.io
 */

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@indiakesar.com'],
            [
                'name' => 'India Kesar Admin',
                'password' => 'Admin@1234', // model casts handle hashing
            ]
        );
    }
}
