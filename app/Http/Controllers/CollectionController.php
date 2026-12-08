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

        $selectedCategory = request()->query('category');

        // dd($selectedCategory);

        $productsQuery = Product::with('category')->where('is_active', true);

        if ($selectedCategory) {
            $productsQuery->whereHas('category', function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory)->where('is_active', true);
            });
        }

        // $products = Product::with('category')->where('is_active', true)->latest()->get();

        $products = $productsQuery->latest()->get();
        
        return view('collection', compact('categories', 'products', 'selectedCategory'));
    }
}
