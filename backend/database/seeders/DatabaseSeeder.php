<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya menyisakan akun Admin Utama
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'approved'
        ]);
    }
}
