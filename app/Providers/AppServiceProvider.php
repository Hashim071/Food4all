<?php

namespace App\Providers;

use App\Models\Campaign;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }


    public function boot(): void
    {
        // View::composer('landing_page', function ($view) {
        //     $campaigns = Campaign::with(['ngo', 'category'])
        //         ->where('status', 'published')
        //         ->orderByDesc('serve_date')
        //         ->take(3)
        //         ->get();

        //     $view->with('campaigns', $campaigns);
        // });
    }
}
