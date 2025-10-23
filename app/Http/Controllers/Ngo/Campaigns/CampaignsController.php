<?php

namespace App\Http\Controllers\Ngo\Campaigns;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;


class CampaignsController extends Controller
{
    public function index()
    {
        // Auto close expired campaigns
        Campaign::whereDate('serve_date', '<', now()->toDateString())
            ->where('status', '!=', 'closed')
            ->update(['status' => 'closed']);
        $campaigns = Campaign::where('ngo_id', Auth::id())
            ->orderByDesc('serve_date')
            ->paginate(10);

        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('ngo.campaigns.campaigns', compact('campaigns', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:160',
            'description' => 'nullable|string',
            'meal_type'   => 'required|in:breakfast,lunch,dinner',
            'serve_date'  => 'required|date',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'status'      => 'required|in:pending,completed,closed',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,pdf,jpg,gif|max:2048',
            'amount'      => 'required|numeric|min:0',
        ]);

        // 🚫 Prevent overlapping campaigns for this NGO on the same date
        $conflict = Campaign::where('ngo_id', Auth::id())
            ->whereDate('serve_date', $data['serve_date'])
            ->where(function ($q) use ($data) {
                $q->where('start_time', '<', $data['end_time'])
                    ->where('end_time',   '>', $data['start_time']);
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['start_time' => 'A campaign already exists in this time window on the selected date.'])
                ->withInput();
        }

        // ✅ Meal-specific ranges
        $ranges = [
            'breakfast' => ['06:00', '09:00'],
            'lunch'     => ['12:00', '15:00'],
            'dinner'    => ['18:00', '21:00'],
        ];
        [$min, $max] = $ranges[$data['meal_type']];

        $inRange = ($data['start_time'] >= $min && $data['start_time'] <= $max) &&
            ($data['end_time']   >= $min && $data['end_time']   <= $max);

        if (!$inRange) {
            throw ValidationException::withMessages([
                'start_time' => "For {$data['meal_type']}, time must be between {$min} and {$max}.",
                'end_time'   => "For {$data['meal_type']}, time must be between {$min} and {$max}.",
            ]);
        }

        // ✅ Realtime status adjustment
        if (\Carbon\Carbon::parse($data['serve_date'])->isPast()) {
            $data['status'] = 'closed';
        } else {
            if (!in_array($data['status'], ['pending', 'completed'])) {
                $data['status'] = 'pending';
            }
        }

        $data['ngo_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('campaigns', 'public');
        }

        Campaign::create($data);

        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function update(Request $request, Campaign $campaign)
    {
        abort_if($campaign->ngo_id !== Auth::id(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:160',
            'description' => 'nullable|string',
            'meal_type'   => 'required|in:breakfast,lunch,dinner',
            'serve_date'  => 'required|date',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'status'      => 'required|in:pending,completed,closed',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,pdf,jpg,gif|max:2048',
            'amount'      => 'required|numeric|min:0',
        ]);

        // 🚫 Prevent overlapping campaigns (excluding current record)
        $conflict = Campaign::where('ngo_id', Auth::id())
            ->whereDate('serve_date', $data['serve_date'])
            ->where('id', '!=', $campaign->id)
            ->where(function ($q) use ($data) {
                $q->where('start_time', '<', $data['end_time'])
                    ->where('end_time',   '>', $data['start_time']);
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['start_time' => 'A campaign already exists in this time window on the selected date.'])
                ->withInput();
        }

        // ✅ Meal-specific ranges
        $ranges = [
            'breakfast' => ['06:00', '09:00'],
            'lunch'     => ['12:00', '15:00'],
            'dinner'    => ['18:00', '21:00'],
        ];
        [$min, $max] = $ranges[$data['meal_type']];

        $inRange = ($data['start_time'] >= $min && $data['start_time'] <= $max) &&
            ($data['end_time']   >= $min && $data['end_time']   <= $max);

        if (!$inRange) {
            throw ValidationException::withMessages([
                'start_time' => "For {$data['meal_type']}, time must be between {$min} and {$max}.",
                'end_time'   => "For {$data['meal_type']}, time must be between {$min} and {$max}.",
            ]);
        }

        // ✅ Realtime status adjustment
        if (\Carbon\Carbon::parse($data['serve_date'])->isPast()) {
            $data['status'] = 'closed';
        } else {
            if (!in_array($data['status'], ['pending', 'completed'])) {
                $data['status'] = 'pending';
            }
        }

        if ($request->hasFile('image')) {
            if ($campaign->image) {
                Storage::disk('public')->delete($campaign->image);
            }
            $data['image'] = $request->file('image')->store('campaigns', 'public');
        }

        $campaign->update($data);

        return redirect()->route('campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    public function destroy(Campaign $campaign)
    {
        // Ownership check
        abort_if($campaign->ngo_id !== Auth::id(), 403);

        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully.');
    }
}
