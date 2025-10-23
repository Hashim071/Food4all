<?php

namespace Database\Seeders;

use App\Models\AllDonors;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DonorSeeder extends Seeder
{
    public function run()
    {
        // Restaurant Donor
        $restaurantUser = User::create([
            'name'     => 'Restaurant ABC',
            'email'    => 'restaurantabc@example.com',
            'contact'  => '123-456-7890',
            'address'  => '123 Main St, City, Country',
            'password' => Hash::make('password123'),
            'role'     => 'donor',
        ]);

        AllDonors::create([
            'user_id'      => $restaurantUser->id,
            'type'         => 'restaurant',
            'food_offered' => 'Pizza, Pasta, Salad',
            'status'       => 'approved', // ✅ new status
        ]);

        // Hotel Donor
        $hotelUser = User::create([
            'name'     => 'Hotel XYZ',
            'email'    => 'hotelxyz@example.com',
            'contact'  => '098-765-4321',
            'address'  => '456 Elm St, City, Country',
            'password' => Hash::make('password123'),
            'role'     => 'donor',
        ]);

        AllDonors::create([
            'user_id'      => $hotelUser->id,
            'type'         => 'hotel',
            'food_offered' => 'Buffet, Sandwiches, Cakes',
            'status'       => 'approved',
        ]);

        // Individual Donor
        $individualUser = User::create([
            'name'     => 'John Doe',
            'email'    => 'johndoe@example.com',
            'contact'  => '111-222-3333',
            'address'  => '789 Oak St, City, Country',
            'password' => Hash::make('password123'),
            'role'     => 'donor',
        ]);

        AllDonors::create([
            'user_id'      => $individualUser->id,
            'type'         => 'individual',
            'food_offered' => 'Vegetables, Fruits, Snacks',
            'status'       => 'pending',
        ]);
    }
}
