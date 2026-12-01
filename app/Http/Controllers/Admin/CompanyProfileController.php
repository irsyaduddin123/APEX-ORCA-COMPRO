<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'APEX ORCA',
                'tagline' => 'MOVE BEYOND LIMITS.',
            ]
        );

        return view('admin.company-profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',

            'hero_label' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|string|max:255',

            'about_heading' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'about_second' => 'nullable|string',
            'about_image' => 'nullable|string|max:255',

            'about_page_heading' => 'nullable|string|max:255',
            'about_page_description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',

            'contact_heading' => 'nullable|string|max:255',
            'contact_description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',

            'home_contact_heading' => 'nullable|string|max:255',
            'home_contact_description' => 'nullable|string',
        ]);

        CompanyProfile::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return redirect()
            ->route('admin.company-profile')
            ->with('success', 'Company Profile berhasil diperbarui.');
    }
}
