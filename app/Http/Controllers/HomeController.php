<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;

class HomeController extends Controller
{
    //
    public function index()
    {
        $profile = CompanyProfile::first();

        $galleries = Gallery::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();
        return view('home', compact('profile', 'galleries'));
    }
}
