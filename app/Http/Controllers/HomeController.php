<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyProfile;

class HomeController extends Controller
{
    //
    public function index()
    {
        $profile = CompanyProfile::first();
        return view('home', compact('profile'));
    }
}
