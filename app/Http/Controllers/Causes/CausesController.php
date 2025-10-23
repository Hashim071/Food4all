<?php

namespace App\Http\Controllers\Causes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CausesController extends Controller
{
    public function index(){
        return view('causes.causes');
    }
}
