<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'sizes' => 'required|array|min:1',
            'sizes.*.size' => 'required|string|max:50|distinct:ignore_case',
            'sizes.*.stock' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $validated) {

            $sizes = collect($validated['sizes'])
                ->map(function ($item) {
                    return [
                        'size' => trim($item['size']),
                        'stock' => (int) $item['stock'],
                    ];
                });

            $totalStock = $sizes->sum('stock');

            $productData = [
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'description' => $validated['description'] ?? null,
                'stock' => $totalStock,
                'sizes' => $sizes->pluck('size')->values()->all(),
            ];

            if ($request->hasFile('image')) {
                $productData['image'] = $request->file('image')
                    ->store('products', 'public');
            }

            $product = Product::create($productData);

            foreach ($sizes as $item) {
                $product->productSizes()->create($item);
            }
        });

        return redirect()->route('admin.collections')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'sizes' => 'required|array|min:1',
            'sizes.*.size' => 'required|string|max:50|distinct:ignore_case',
            'sizes.*.stock' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $product, $validated) {

            $sizes = collect($validated['sizes'])
                ->map(function ($item) {
                    return [
                        'size' => trim($item['size']),
                        'stock' => (int) $item['stock'],
                    ];
                });

            $totalStock = $sizes->sum('stock');

            $productData = [
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'description' => $validated['description'] ?? null,
                'stock' => $totalStock,
                'sizes' => $sizes->pluck('size')->values()->all(),
            ];

            if ($request->hasFile('image')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $productData['image'] = $request->file('image')
                    ->store('products', 'public');
            }

            $product->update($productData);

            // Sinkronkan stok setiap ukuran
            $product->productSizes()->delete();

            foreach ($sizes as $item) {
                $product->productSizes()->create($item);
            }
        });

        return redirect()->route('admin.collections')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.collections')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return redirect()->route('admin.collections')
            ->with('success', 'Status produk berhasil diperbarui.');
    }
}
