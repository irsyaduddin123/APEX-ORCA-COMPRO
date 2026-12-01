<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomePageController extends Controller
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

        return view('admin.home-page', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_label' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'about_heading' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'about_second' => 'nullable|string',
            'about_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'home_contact_heading' => 'nullable|string|max:255',
            'home_contact_description' => 'nullable|string',
        ]);

        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'APEX ORCA',
                'tagline' => 'MOVE BEYOND LIMITS.',
            ]
        );

        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image) {
                Storage::disk('public')->delete($profile->hero_image);
            }

            $validated['hero_image'] = $request->file('hero_image')
                ->store('home/hero', 'public');
        }

        if ($request->hasFile('about_image')) {
            if ($profile->about_image) {
                Storage::disk('public')->delete($profile->about_image);
            }

            $validated['about_image'] = $request->file('about_image')
                ->store('home/about', 'public');
        }

        $profile->update($validated);

        return redirect()
            ->route('admin.home-page')
            ->with('success', 'Home Page berhasil diperbarui.');
    }
}
