<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AboutPageController extends Controller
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

        return view('admin.about-page', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'about_page_label' => 'nullable|string|max:255',
            'about_page_heading' => 'nullable|string|max:255',
            'about_page_description' => 'nullable|string',
            'about_page_paragraph2' => 'nullable|string',
            'about_page_paragraph3' => 'nullable|string',
        ]);

        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'APEX ORCA',
                'tagline' => 'MOVE BEYOND LIMITS.',
            ]
        );

        $profile->update($validated);

        return redirect()
            ->route('admin.about-page')
            ->with('success', 'About Page berhasil diperbarui.');
    }
}
