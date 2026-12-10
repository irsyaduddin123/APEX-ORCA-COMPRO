<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil kategori aktif
        $categories = Category::where('is_active', true)
            ->with([
                'products' => function ($query) {
                    $query->where('is_active', true)
                        ->with('productSizes');
                }
            ])
            ->get();

        // Filter kategori
        $selectedCategory = $request->query('category');

        // Pencarian produk
        $search = $request->query('search');

        // Sorting produk
        $sort = $request->query('sort', 'latest');

        // Query produk aktif
        $productsQuery = Product::with(['category', 'productSizes'])
            ->where('is_active', true);

        // Filter berdasarkan kategori
        if ($selectedCategory) {
            $productsQuery->whereHas('category', function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory)
                    ->where('is_active', true);
            });
        }

        // Pencarian berdasarkan nama produk
        if ($search) {
            $productsQuery->where('name', 'LIKE', '%' . $search . '%');
        }

        // Pengurutan produk
        switch ($sort) {
            case 'price_low':
                $productsQuery->orderByRaw('COALESCE(discount_price, price) ASC');
                break;

            case 'price_high':
                $productsQuery->orderByRaw('COALESCE(discount_price, price) DESC');
                break;

            default:
                $productsQuery->latest();
                break;
        }

        $products = $productsQuery->get();

        return view('collection', compact(
            'categories',
            'products',
            'selectedCategory',
            'search',
            'sort'
        ));
    }
}
