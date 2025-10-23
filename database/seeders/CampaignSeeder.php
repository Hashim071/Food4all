<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        // 🟢 Find first NGO user
        $ngo = User::where('role', 'ngo')->first();
        if (!$ngo) {
            $this->command->warn("⚠️ No NGO user found. Please create an NGO user first.");
            return;
        }

        // 🟢 Get categories for mapping
        $cookedFood   = Category::where('name', 'Cooked Food')->first();
        $rawFood      = Category::where('name', 'Uncooked / Raw Food')->first();
        $beverages    = Category::where('name', 'Beverages')->first();
        $groceries    = Category::where('name', 'Groceries')->first();

        $campaigns = [
            [
                'ngo_id'      => $ngo->id,
                'category_id' => $cookedFood?->id,
                'title'       => 'Morning Breakfast for Students',
                'description' => 'Nutritious breakfast meals for underprivileged school children.',
                'meal_type'   => 'breakfast',
                'serve_date'  => Carbon::today()->addDays(2),
                'start_time'  => '07:00',
                'end_time'    => '09:00',
                'status'      => 'pending',
                'image'       => 'assets/images/logo/Breakfast for Street Children.jpg',
                'amount'      => 1500.00,
            ],
            [
                'ngo_id'      => $ngo->id,
                'category_id' => $cookedFood?->id,
                'title'       => 'Community Lunch Drive',
                'description' => 'Serving fresh lunch meals to homeless individuals in the city.',
                'meal_type'   => 'lunch',
                'serve_date'  => Carbon::today()->addDays(3),
                'start_time'  => '12:30',
                'end_time'    => '14:30',
                'status'      => 'pending',
                'image'       => 'assets/images/logo/Community Lunch Drive.jpg',
                'amount'      => 2500.00,
            ],
            [
                'ngo_id'      => $ngo->id,
                'category_id' => $groceries?->id,
                'title'       => 'Evening Grocery Pack Distribution',
                'description' => 'Essential grocery packages (flour, rice, pulses) for needy families.',
                'meal_type'   => 'dinner', // 👈 controller restricts to dinner
                'serve_date'  => Carbon::today()->addDays(5),
                'start_time'  => '18:30',
                'end_time'    => '20:30',
                'status'      => 'pending',
                'image'       => 'assets/images/logo/Evening Grocery Pack Distribution.webp',
                'amount'      => 8000.00,
            ],
            [
                'ngo_id'      => $ngo->id,
                'category_id' => $beverages?->id,
                'title'       => 'Lunch-time Water & Juice Distribution',
                'description' => 'Free bottled water and juices distributed in slum areas during heatwaves.',
                'meal_type'   => 'lunch', // 👈 must be lunch
                'serve_date'  => Carbon::today()->addDays(4),
                'start_time'  => '12:15',
                'end_time'    => '14:00',
                'status'      => 'pending',
                'image'       => 'assets/images/logo/Lunch-time Water & Juice Distribution.jpeg',
                'amount'      => 2000.00,
            ],
            [
                'ngo_id'      => $ngo->id,
                'category_id' => $cookedFood?->id,
                'title'       => 'Special Ramadan Iftar',
                'description' => 'Organizing Iftar meals during Ramadan for fasting individuals and families.',
                'meal_type'   => 'dinner',
                'serve_date'  => Carbon::today()->addDays(10),
                'start_time'  => '18:45',
                'end_time'    => '20:00',
                'status'      => 'pending',
                'image'       => 'assets/images/logo/Special Ramadan Iftar.jpg',
                'amount'      => 5000.00,
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::create($campaign);
        }

        $this->command->info('✅ 5 demo campaigns seeded successfully (controller rules respected).');
    }
}
