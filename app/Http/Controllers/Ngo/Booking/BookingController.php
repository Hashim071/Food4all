<?php

namespace App\Http\Controllers\Ngo\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // List bookings for logged-in NGO
    public function index()
    {
        $ngoId = Auth::id();

        $bookings = Booking::with(['campaign', 'donor'])
            ->whereHas('campaign', fn($q) => $q->where('ngo_id', Auth::id()))
            ->latest()
            ->paginate(10);


        return view('ngo.booking.bookings', compact('bookings'));
    }

    // Delete booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Ensure booking belongs to current NGO
        if ($booking->ngo_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
