<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure at least one donor exists
        $donor = User::where('role', 'donor')->first();
        if (!$donor) {
            $donor = User::create([
                'name'     => 'Demo Donor',
                'email'    => 'donor@example.com',
                'password' => bcrypt('password123'),
                'role'     => 'donor',
            ]);
        }

        $ngos = User::where('role', 'ngo')->get();
        if ($ngos->isEmpty()) {
            $this->command->warn('⚠️ Skipping BookingSeeder: No NGOs found.');
            return;
        }

        $categoryId = Category::first()?->id;

        foreach ($ngos as $ngo) {
            // Pick/create a campaign for THIS NGO
            $campaign = Campaign::where('ngo_id', $ngo->id)->first();

            if (!$campaign) {
                $campaign = Campaign::create([
                    'ngo_id'      => $ngo->id,
                    'category_id' => $categoryId,
                    'title'       => "Sample Campaign for {$ngo->name}",
                    'description' => 'Auto-seeded',
                    'meal_type'   => 'lunch',             // breakfast|lunch|dinner
                    'serve_date'  => now()->toDateString(),
                    'start_time'  => '12:00',
                    'end_time'    => '14:00',
                    'status'      => 'published',         // draft|published|closed
                ]);
            }

            // Helper for random booking status from allowed set
            $status = fn () => Arr::random(['pending', 'confirmed', 'cancelled', 'completed']);

            Booking::insert([
                [
                    'campaign_id' => $campaign->id,
                    'donor_id'    => $donor->id,
                    'servings'    => 20,
                    'contact'     => '0300-1234567',
                    'notes'       => 'Need packed meals for orphanage visit.',
                    'status'      => 'pending',
                    'booked_at'   => Carbon::now()->subDays(2),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'campaign_id' => $campaign->id,
                    'donor_id'    => $donor->id,
                    'servings'    => 50,
                    'contact'     => 'donor@example.com',
                    'notes'       => 'Lunch meals, please confirm delivery location.',
                    'status'      => 'confirmed',
                    'booked_at'   => Carbon::now()->subDay(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'campaign_id' => $campaign->id,
                    'donor_id'    => $donor->id,
                    'servings'    => 10,
                    'contact'     => '042-111-222-333',
                    'notes'       => 'Breakfast booking for kids school.',
                    'status'      => 'completed',
                    'booked_at'   => Carbon::now(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
            ]);
        }

        $this->command->info('✅ BookingSeeder: Bookings seeded per NGO using campaign linkage.');
    }
}
