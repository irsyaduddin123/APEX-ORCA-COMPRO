
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Page Heading --}}
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted mb-0">
            Welcome back to APEX ORCA Administration Panel.
        </p>
    </div>

    {{-- Statistics --}}
    <div class="row g-4">

        {{-- Total Products --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Products</p>
                        <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fa-solid fa-box fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Categories --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Categories</p>
                        <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fa-solid fa-layer-group fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Orders</p>
                        <h2 class="fw-bold mb-0">{{ $totalOrders }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fa-solid fa-cart-shopping fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Orders --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Pending Orders</p>
                        <h2 class="fw-bold mb-0">{{ $pendingOrders }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded p-3">
                        <i class="fa-solid fa-clock fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Orders --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Recent Orders</h5>
                    <small class="text-muted">Latest 5 orders</small>
                </div>

                <a href="{{ route('admin.orders') }}"
                    class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
        </div>

        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Source</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $order->order_number }}
                                </td>

                                <td>{{ $order->customer_name }}</td>

                                <td>{{ ucfirst($order->order_source) }}</td>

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
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No orders available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Quick Access --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Website Management</h5>

            <p class="text-muted mb-3">
                Manage your APEX ORCA website from one place.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.collections') }}"
                    class="btn btn-outline-dark">
                    <i class="fa-solid fa-layer-group me-1"></i>
                    Manage Collections
                </a>

                <a href="{{ route('admin.gallery') }}"
                    class="btn btn-outline-dark">
                    <i class="fa-solid fa-images me-1"></i>
                    Manage Gallery
                </a>

                <a href="{{ route('admin.orders') }}"
                    class="btn btn-outline-dark">
                    <i class="fa-solid fa-cart-shopping me-1"></i>
                    Manage Orders
                </a>

                <a href="{{ route('admin.reports') }}"
                    class="btn btn-outline-dark">
                    <i class="fa-solid fa-chart-column me-1"></i>
                    View Reports
                </a>
            </div>
        </div>
    </div>

@endsection
