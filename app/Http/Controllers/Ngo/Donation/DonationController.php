<?php

namespace App\Http\Controllers\Ngo\Donation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\AllDonors;
use App\Models\Campaign;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with(['donor', 'campaign'])->latest()->get();
        $donors = AllDonors::all();
        $campaigns = Campaign::all();

        return view('ngo.donation.donations', compact('donations', 'donors', 'campaigns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'all_donor_id'   => 'required|exists:all_donors,id',
            'campaign_id'    => 'required|exists:campaigns,id',
            'donation_type'  => 'required|in:Food,Money',
            'food_details'   => 'nullable|string',
            'expiry_time'    => 'nullable|date',
            'pickup_option'  => 'nullable|in:pickup,dropoff',
            'amount'         => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank',
            'bank_reference' => 'nullable|string',
            'status'         => 'nullable|in:pending,approved,rejected',
        ]);

        // Get donor record and link user_id
        $donor = AllDonors::findOrFail($data['all_donor_id']);
        $data['user_id'] = $donor->user_id;

        Donation::create($data);

        return redirect()->route('donations.index')->with('success', 'Donation added successfully.');
    }

    public function update(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'all_donor_id'   => 'required|exists:all_donors,id',
            'campaign_id'    => 'required|exists:campaigns,id',
            'donation_type'  => 'required|in:Food,Money',
            'food_details'   => 'nullable|string',
            'expiry_time'    => 'nullable|date',
            'pickup_option'  => 'nullable|in:pickup,dropoff',
            'amount'         => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank',
            'bank_reference' => 'nullable|string',
            'status'         => 'nullable|in:pending,approved,rejected',
        ]);

        // Update user_id from donor
        $donor = AllDonors::findOrFail($data['all_donor_id']);
        $data['user_id'] = $donor->user_id;

        // Update donation
        $donation->update($data);

        // ✅ Sync status to AllDonors
        $donor->update([
            'status' => $data['status'] ?? $donor->status,
        ]);

        // ✅ Update campaign progress
        if ($data['status'] === 'approved') {
            $campaign = Campaign::find($data['campaign_id']);

            // If money donation, decrement campaign amount
            if ($data['donation_type'] === 'Money' && $data['amount'] > 0) {
                $campaign->decrement('amount', $data['amount']);
            }

            $campaign->refresh();
            $campaign->checkCompletion();
        }

        return redirect()->route('donations.index')->with('success', 'Donation updated successfully.');
    }

    public function createForCampaign($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        $donors   = AllDonors::all();

        return view('all_donations', compact('campaign', 'donors'));
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();
        return redirect()->route('donations.index')->with('success', 'Donation deleted successfully.');
    }
}
