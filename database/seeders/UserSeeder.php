<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // For NGO
        User::create([
            'name' => 'NGO User',
            'email' => 'ngo@example.com',
            'contact' => '03001234567',
            'address' => 'Lahore, Pakistan',
            'password' => Hash::make('password'),
            'role' => 'ngo',
        ]);

        // For Donor
        User::create([
            'name' => 'Donor User',
            'email' => 'donor@example.com',
            'contact' => '03009876543',
            'address' => 'Karachi, Pakistan',
            'password' => Hash::make('password'),
            'role' => 'donor',
        ]);
    }
}
