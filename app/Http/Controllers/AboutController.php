<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;

class AboutController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();

        return view('about', compact('profile'));
    }
}