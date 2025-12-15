<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin JobFinder',
            'email' => 'admin@jobfinder.com',
            'password' => Hash::make('password'),
            'role' => 'admin', // Role Admin
        ]);

        // Akun Pelamar
        User::create([
            'name' => 'Pelamar Kerja',
            'email' => 'pelamar@jobfinder.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar', // Role Pelamar
        ]);
    }
}