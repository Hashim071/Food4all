<?php

namespace App\Http\Controllers\Public;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\AllDonors;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PublicDonationController extends Controller
{
    public function index($campaignId = null)
    {
        $campaign = $campaignId
            ? Campaign::with('category')->where('status', 'pending')->findOrFail($campaignId)
            : Campaign::with('category')->where('status', 'pending')->latest()->first();

        $donors = AllDonors::with('user')->get();
        $donations = Donation::with(['campaign', 'donor.user'])->latest()->paginate(10);

        // ✅ Agar campaign complete ho gaya hai
        if ($campaign && $campaign->isCompleted()) {
            return view('all_donations', compact('donations', 'campaign', 'donors'))
                ->with('campaign_full', true);
        }

        return view('all_donations', compact('donations', 'campaign', 'donors'));
    }
    public function store(Request $request)
    {
        $campaign = Campaign::findOrFail($request->campaign_id);

        if ($campaign->isCompleted()) {
            return redirect()->back()->withErrors(['campaign' => '❌ Donations are closed for this campaign.']);
        }
        $validated = $request->validate([
            'campaign_id'    => 'required|exists:campaigns,id',
            'donor_name'     => 'required|string|max:255',
            'donor_email'    => 'required|email|max:255',
            'donor_phone'    => 'required|string|max:20',
            'donor_address'  => 'required|string|max:255',
            'donation_type'  => 'required|in:food,money',
            'food_details'   => 'nullable|string',
            'expiry_time'    => 'nullable|date',
            'pickup_option'  => 'nullable|in:pickup,dropoff',
            'amount'         => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank,easypaisa,jazzcash',
            'bank_reference' => 'nullable|string|max:255',
            'all_donor_id'   => 'nullable|exists:all_donors,id',
        ]);

        // 🟢 Create or update User
        $user = User::updateOrCreate(
            ['email' => $validated['donor_email']],
            [
                'name'     => $validated['donor_name'],
                'contact'  => $validated['donor_phone'],
                'address'  => $validated['donor_address'],
                'role'     => 'donor',
                'password' => bcrypt('password123'),
            ]
        );

        // 🟢 Create or update AllDonors
        $donor = AllDonors::updateOrCreate(
            ['user_id' => $user->id],
            [
                'name'         => $validated['donor_name'],
                'type'         => $request->all_donor_id
                    ? AllDonors::find($request->all_donor_id)->type
                    : 'individual',
                'food_offered' => $validated['food_details'] ?? null,
            ]
        );

        $paymentMethod = $validated['donation_type'] === 'money'
            ? ($validated['payment_method'] ?? 'cash')
            : 'cash';

        // 🟢 Create donation
        $donation = Donation::create([
            'user_id'        => $user->id,
            'campaign_id'    => $validated['campaign_id'],
            'all_donor_id'   => $donor->id,
            'donation_type'  => $validated['donation_type'],
            'food_details'   => $validated['food_details'] ?? null,
            'expiry_time'    => $validated['donation_type'] === 'food' ? $validated['expiry_time'] : null,
            'pickup_option'  => $validated['donation_type'] === 'food' ? $validated['pickup_option'] : null,
            'amount'         => $validated['donation_type'] === 'money' ? $validated['amount'] : null,
            'payment_method' => $paymentMethod,
            'bank_reference' => $paymentMethod === 'bank' ? $validated['bank_reference'] : null,
            'status'         => 'pending',
        ]);

        // 🟢 Update campaign amount if money donation
        if ($donation->donation_type === 'money' && $donation->amount > 0) {
            $campaign = Campaign::find($validated['campaign_id']);
            $campaign->decrement('amount', $donation->amount);
            $campaign->refresh();
            $campaign->checkCompletion(); // make sure this exists in your Campaign model
        }

        $donation->load(['user', 'donor', 'campaign']);

        return redirect()->back()->with('donation_success', $donation);
    }
}
