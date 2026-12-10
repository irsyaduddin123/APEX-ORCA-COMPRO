<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // Total produk
        $totalProducts = Product::count();

        // Total kategori
        $totalCategories = Category::count();

        // Total seluruh pesanan
        $totalOrders = Order::count();

        // Pesanan yang menunggu konfirmasi
        $pendingOrders = Order::where('status', 'pending')->count();

        // Lima pesanan terbaru
        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'recentOrders'
        ));
    }
}