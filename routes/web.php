<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Blog\BlogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\About\AboutController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Events\EventController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Causes\CausesController;
use App\Http\Controllers\Ngo\NgoDashboardController;
use App\Http\Controllers\Contact\ContactUsController;
use App\Http\Controllers\Ngo\Booking\BookingController;
use App\Http\Controllers\Donor\DonorDashboardController;
use App\Http\Controllers\Ngo\AllDonors\DonorsController;
use App\Http\Controllers\Ngo\Donation\DonationController;
use App\Http\Controllers\Public\PublicDonationController;
use App\Http\Controllers\Ngo\Campaigns\CampaignsController;
use App\Http\Controllers\Ngo\AllCategories\CategoryController;


// Route::get('/', function () {
//     return view('landing_page');
// })->name('dashboard');

Route::get('/', [HomeController::class, 'index'])->name('dashboard');



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register'])->name('register.post');



Route::get('/about', [AboutController::class, 'index'])->name('about.index');


Route::get('/causes', [CausesController::class, 'index'])->name('causes.index');


Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

Route::get('/contact', [ContactUsController::class, 'index'])->name('contact.index');


Route::get('/events', [EventController::class, 'index'])->name('events.index');




// Public donation create (for specific campaign)
Route::get('/campaigns/{campaign}/donate', [DonationController::class, 'createForCampaign'])->name('donations.createForCampaign');


Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
Route::put('/donations/{donation}', [DonationController::class, 'update'])->name('donations.update');
Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');



// Show all donations
Route::get('/all-donations/{campaign?}', [PublicDonationController::class, 'index'])->name('all_donations');
// Store donation
Route::post('/publicdonations/store', [PublicDonationController::class, 'store'])->name('donations.store');


// NGO routes - only accessible by users with role 'ngo'
Route::middleware(['auth', RoleMiddleware::class . ':ngo'])->group(function () {
    Route::get('/ngo/dashboard', [NGODashboardController::class, 'index'])
        ->name('ngo.ngo_dashboard');

    // routes/web.php


    Route::get('/all_donors', [DonorsController::class, 'index'])->name('all_donors.index');
    Route::post('/all_donors/store', [DonorsController::class, 'store'])->name('all_donors.store');
    Route::put('/all_donors/{donor}', [DonorsController::class, 'update'])->name('all_donors.update');
    Route::delete('/all_donors/{donor}', [DonorsController::class, 'destroy'])->name('all_donors.destroy');


    // routes/web.php


    Route::get('/all_categories', [CategoryController::class, 'index'])->name('all_categories.index');
    Route::post('/all_categories', [CategoryController::class, 'store'])->name('all_categories.store');
    Route::put('/all_categories/{category}', [CategoryController::class, 'update'])->name('all_categories.update');
    Route::delete('/all_categories/{category}', [CategoryController::class, 'destroy'])->name('all_categories.destroy');



    Route::get('/campaigns', [CampaignsController::class, 'index'])->name('campaigns.index');
    Route::post('/campaigns', [CampaignsController::class, 'store'])->name('campaigns.store');
    Route::put('/campaigns/{campaign}', [CampaignsController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [CampaignsController::class, 'destroy'])->name('campaigns.destroy');


    // NGO Bookings
    Route::get('ngo/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::delete('ngo/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});



// Donor routes - only accessible by users with role 'donor'
Route::middleware(['auth', RoleMiddleware::class . ':donor'])->group(function () {
    Route::get('/donor/dashboard', [DonorDashboardController::class, 'index'])
        ->name('donor.donor_dashboard');
});
