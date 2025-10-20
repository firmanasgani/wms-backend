<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User as Users;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Users::create([
            'id' => (string) Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@email.com',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
        ]);
        Users::create([
            'id' => (string) Str::uuid(),
            'name' => 'Staff User',
            'email' => 'staff@email.com',
            'password' => Hash::make('Password123'),
            'role' => 'staff',
        ]);
    }
}
