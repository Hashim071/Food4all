<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Booking;
use App\Models\Campaign;
use App\Models\Donation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Use the User model
use App\Models\AllDonors; // Use the AllDonors model to join with users

class NgoDashboardController extends Controller
{
    public function index()
    {
        $ngoId = Auth::id();

        // Total campaigns
        $totalCampaigns = Campaign::where('ngo_id', $ngoId)->count();

        // Total approved donors
        $totalDonors = User::join('all_donors', 'users.id', '=', 'all_donors.user_id')
            ->where('users.role', 'donor')
            ->where('all_donors.status', 'approved') // ✅ only approved
            ->count();

        // Total donations for this NGO's campaigns (only approved)
        $totalDonations = Donation::whereHas('campaign', function ($q) use ($ngoId) {
            $q->where('ngo_id', $ngoId);
        })->where('status', 'approved')  // ✅ only approved donations
            ->sum('amount');

        // Food donations for this NGO's campaigns (only approved)
        $foodDonations = Donation::whereHas('campaign', function ($q) use ($ngoId) {
            $q->where('ngo_id', $ngoId);
        })
            ->where('donation_type', 'Food') // only food donations
            ->where('status', 'approved')     // ✅ only approved donations
            ->count();

        return view('ngo.ngo_dashboard', compact(
            'totalCampaigns',
            'totalDonors',
            'totalDonations',
            'foodDonations'
        ));
    }
}
