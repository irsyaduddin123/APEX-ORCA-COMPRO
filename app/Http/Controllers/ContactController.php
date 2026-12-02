<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;

class ContactController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();

        return view('contact', compact('profile'));
    }
}
