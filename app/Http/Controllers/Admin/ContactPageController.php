<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class ContactPageController extends Controller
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

        return view('admin.contact-page', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'contact_heading' => 'nullable|string|max:255',
            'contact_description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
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
            ->route('admin.contact-page')
            ->with('success', 'Contact Page berhasil diperbarui.');
    }
}

