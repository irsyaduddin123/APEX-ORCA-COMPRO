@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold">Orders</h1>
                <p class="text-muted mb-0">
                    Manage customer orders from all sales channels.
                </p>
            </div>

            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Add Order
            </a>
        </div>
        {{-- Filter Orders --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.orders') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="search" class="form-label fw-semibold">
                                Cari Pesanan
                            </label>

                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Nomor pesanan, nama, atau WhatsApp..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">
                                Status Pesanan
                            </label>

                            <select name="status" id="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="order_source" class="form-label fw-semibold">
                                Sumber Pesanan
                            </label>

                            <select name="order_source" id="order_source" class="form-select">
                                <option value="">Semua Sumber</option>
                                <option value="offline" {{ request('order_source') === 'offline' ? 'selected' : '' }}>
                                    Offline
                                </option>
                                <option value="shopee" {{ request('order_source') === 'shopee' ? 'selected' : '' }}>
                                    Shopee
                                </option>
                                <option value="tiktok" {{ request('order_source') === 'tiktok' ? 'selected' : '' }}>
                                    TikTok
                                </option>
                                <option value="whatsapp" {{ request('order_source') === 'whatsapp' ? 'selected' : '' }}>
                                    WhatsApp
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-filter me-1"></i>
                                Filter
                            </button>

                            <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Source</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $order->order_number }}
                                    </td>

                                    <td>
                                        {{ $order->customer_name }}
                                        <small class="d-block text-muted">
                                            {{ $order->customer_phone }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $order->order_source }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($order->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($order->status === 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
