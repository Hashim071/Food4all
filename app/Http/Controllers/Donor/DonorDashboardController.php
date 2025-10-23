<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DonorDashboardController extends Controller
{
    public function index(){
        return view('donor.donor_dashboard');
    }
}
