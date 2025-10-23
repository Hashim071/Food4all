<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCampaign = Campaign::where('status', '!=', 'closed')
            ->whereDate('serve_date', '>=', Carbon::today())
            ->orderBy('serve_date')
            ->first();

        if (!$featuredCampaign) {
            $featuredCampaign = Campaign::orderByDesc('serve_date')->first();
        }

        $campaigns = Campaign::latest()->take(5)->get(); // ya jitne chahiye

        return view('landing_page', compact('featuredCampaign', 'campaigns'));
    }
}
