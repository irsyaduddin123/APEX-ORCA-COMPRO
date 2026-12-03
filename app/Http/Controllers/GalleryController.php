<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('gallery', compact('galleries'));
    }
}