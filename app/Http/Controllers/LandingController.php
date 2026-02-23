<?php

namespace App\Http\Controllers;

use App\Models\Stationary;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $Stationary = Stationary::all();
        return view('landing.index', compact('Stationary'));
}
}
