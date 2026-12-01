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
            'about' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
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
