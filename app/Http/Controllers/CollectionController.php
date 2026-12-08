<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->with(['products'=> function($query) {
            $query->where('is_active', true);
        }])->get();

        $products =Product::with('category')->where('is_active', true)->latest()->get();
        return view('collections.index', compact('categories', 'products'));
    }
}
