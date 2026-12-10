<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan sumber pesanan
        if ($request->filled('order_source')) {
            $query->where('order_source', $request->order_source);
        }
        // Pencarian pesanan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::with('productSizes')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'nullable|string',
            'order_source' => 'required|in:offline,shopee,tiktok,whatsapp',
            'notes' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.size' => 'required|string|max:50',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $orderItems = [];
            $requestedStock = [];
            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::where('is_active', true)
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak tersedia.',
                    ]);
                }

                $size = $product->productSizes()
                    ->where('size', $item['size'])
                    ->lockForUpdate()
                    ->first();

                if (!$size) {
                    throw ValidationException::withMessages([
                        'items' => "Ukuran {$item['size']} tidak tersedia untuk {$product->name}.",
                    ]);
                }

                $requestedStock[$size->id] = ($requestedStock[$size->id] ?? 0)
                    + (int) $item['quantity'];

                $price = $product->discount_price ?? $product->price;
                $subtotal = $price * $item['quantity'];

                $totalAmount += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'size' => $size->size,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            foreach ($requestedStock as $sizeId => $quantity) {
                $size = ProductSize::find($sizeId);

                if (!$size || $size->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok tidak mencukupi untuk salah satu ukuran yang dipilih.',
                    ]);
                }
            }

            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'] ?? null,
                'order_source' => $validated['order_source'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            $order->items()->createMany($orderItems);
        });

        return redirect()->route('admin.orders')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }
    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        DB::transaction(function () use ($order) {

            $order = Order::with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            // Pastikan pesanan masih Pending
            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini sudah diproses sebelumnya.',
                ]);
            }

            foreach ($order->items as $item) {

                $size = ProductSize::where('product_id', $item->product_id)
                    ->where('size', $item->size)
                    ->lockForUpdate()
                    ->first();

                if (!$size || $size->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'order' => "Stok {$item->product_name} ukuran {$item->size} tidak mencukupi.",
                    ]);
                }

                // Kurangi stok ukuran
                $size->decrement('stock', $item->quantity);

                // Perbarui total stok produk
                $product = Product::find($item->product_id);

                if ($product) {
                    $product->update([
                        'stock' => $product->productSizes()->sum('stock'),
                    ]);
                }
            }

            // Ubah status pesanan
            $order->update([
                'status' => 'confirmed',
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dikonfirmasi dan stok telah diperbarui.');
    }
    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($order, $validated) {

            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Hanya pesanan Pending yang dapat dibatalkan.',
                ]);
            }

            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
