<?php

namespace App\Http\Controllers\Ngo\AllDonors;

use App\Http\Controllers\Controller;
use App\Models\AllDonors;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DonorsController extends Controller
{
    // Display a paginated list of donors
    public function index()
    {
        $donors = AllDonors::with('user')->latest()->paginate(10);
        return view('ngo.all_donors.donors', compact('donors'));
    }

    // Store a newly created donor
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            // User info
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email',
            'contact' => 'nullable|string|max:255',
            'address' => 'nullable|string',

            // Donor specific
            'type'         => 'required|in:restaurant,hotel,individual',
            'food_offered' => 'nullable|string',
        ]);

        // Step 1: Create User
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'contact'  => $validated['contact'] ?? null,
            'address'  => $validated['address'] ?? null,
            'role'     => 'donor',
            'password' => bcrypt(Str::random(10)), // Random secure password
        ]);

        // Step 2: Create AllDonors entry
        AllDonors::create([
            'user_id'      => $user->id,
            'type'         => $validated['type'],
            'food_offered' => $validated['food_offered'] ?? null,
        ]);

        // Redirect with success message
        return redirect()->route('all_donors.index')->with('success', 'Donor created successfully!');
    }

    // Update the status of a donor
    public function update(Request $request, $id)
    {
        // Retrieve donor and related user
        $donor = AllDonors::with('user')->findOrFail($id);

        // Validate only status
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        // Update donor status
        $donor->update([
            'status' => $validated['status'],
        ]);

        // Redirect with success message
        return redirect()->route('all_donors.index')->with('success', 'Donor status updated successfully!');
    }

    // Delete a donor and related user
    public function destroy($id)
    {
        // Retrieve donor and related user
        $donor = AllDonors::with('user')->findOrFail($id);

        // Cascade delete for user and associated donor
        $donor->user->delete();

        // Redirect with success message
        return redirect()->route('all_donors.index')->with('success', 'Donor deleted successfully!');
    }

    // Method to search donors by name or email
    public function search(Request $request)
    {
        $searchQuery = $request->input('query');

        $donors = AllDonors::with('user')
            ->where('name', 'like', '%' . $searchQuery . '%')
            ->orWhere('email', 'like', '%' . $searchQuery . '%')
            ->paginate(10);

        return view('ngo.all_donors.donors', compact('donors'));
    }
}
