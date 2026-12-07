<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun Admin default untuk autentikasi Dashboard Admin (Latihan 7 - INT-2).
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@portfolio.test'],
            [
                'name'              => 'Revaliano Daffa Irawan',
                'password'          => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
