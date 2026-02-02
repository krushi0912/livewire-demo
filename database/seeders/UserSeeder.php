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
            'name' => 'Super admin',
            'email' => "admin@yopmail.com",
            'phone' => "2814519906",
            'gender' => 'female',
            'dob' => '2003-03-12',
            'role' => 'admin',
            'status' => 1,
            'password' => Hash::make('123456789')
        ]);
    }
}
