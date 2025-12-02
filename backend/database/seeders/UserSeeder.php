<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password123'), // Password otomatis di-enkripsi
            'address'  => 'Jl. Magelang No. 1',
            'photo'    => null,
        ]);
    }
}