<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
    //
        public function show ($slug){
        $product = Product::with('category')
        -> where('slug', $slug)
        -> where('is_active', true)
        -> firstOrFail();

        return view('product-detail', compact('product'));
    }
}
