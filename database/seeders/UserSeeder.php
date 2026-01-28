<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@eduplan.com',
            'password' => Hash::make('admin123456'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create some regular users
        User::create([
            'name' => 'Guru Pembimbing',
            'email' => 'guru@eduplan.com',
            'password' => Hash::make('guru123456'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Pendidik',
            'email' => 'pendidik@eduplan.com',
            'password' => Hash::make('pendidik123456'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
    }
}
