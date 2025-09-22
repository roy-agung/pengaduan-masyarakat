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
        User::create([
            'name' => 'Head Staff',
            'email' => 'admin@gmail.com',
            'role' => 'head-staff',
            'password' => Hash::make('123'),
        ]);
        User::create([
            'name' => 'staff',
            'email' => 'staff@gmail.com',
            'role' => 'staff',
            'password' => Hash::make('123'),
        ]);
        User::create([
            'name' => 'Guest',
            'email' => 'guest@gmail.com',
            'role' => 'guest',
            'password' => Hash::make('123'),
        ]);
        //
    }
}
