@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- Page Heading --}}
        <div class="mb-4">
            <h1 class="h3 fw-bold">Sales Reports</h1>
            <p class="text-muted mb-0">
                Monitor APEX ORCA sales performance and order statistics.
            </p>
        </div>

        {{-- Filter Period --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.reports') }}" method="GET">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4">
                            <label for="start_date" class="form-label fw-semibold">
                                Start Date
                            </label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="end_date" class="form-label fw-semibold">
                                End Date
                            </label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-filter me-1"></i>
                                Apply Filter
                            </button>

                            <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="row g-3">

            {{-- Total Revenue --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Total Revenue</p>
                                <h4 class="fw-bold mb-0">
                                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                                </h4>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                                <i class="fa-solid fa-wallet fa-lg"></i>
                            </div>
                        </div>
                        <small class="text-muted">Confirmed orders only</small>
                    </div>
                </div>
            </div>

            {{-- Confirmed Orders --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Confirmed Orders</p>
                                <h4 class="fw-bold mb-0">{{ $totalConfirmed }}</h4>
                            </div>
                            <div class="bg-success bg-opacity-10 text-success rounded p-3">
                                <i class="fa-solid fa-circle-check fa-lg"></i>
                            </div>
                        </div>
                        <small class="text-muted">Successfully confirmed</small>
                    </div>
                </div>
            </div>

            {{-- Pending Orders --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Pending Orders</p>
                                <h4 class="fw-bold mb-0">{{ $totalPending }}</h4>
                            </div>
                            <div class="bg-warning bg-opacity-10 text-warning rounded p-3">
                                <i class="fa-solid fa-clock fa-lg"></i>
                            </div>
                        </div>
                        <small class="text-muted">Waiting for confirmation</small>
                    </div>
                </div>
            </div>

            {{-- Cancelled Orders --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Cancelled Orders</p>
                                <h4 class="fw-bold mb-0">{{ $totalCancelled }}</h4>
                            </div>
                            <div class="bg-danger bg-opacity-10 text-danger rounded p-3">
                                <i class="fa-solid fa-circle-xmark fa-lg"></i>
                            </div>
                        </div>
                        <small class="text-muted">Cancelled orders</small>
                    </div>
                </div>
            </div>

        </div>

    </div>
    {{-- Orders by Source --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">Orders by Source</h5>
            <p class="text-muted small mb-0">
                Confirmed orders grouped by sales channel.
            </p>
        </div>

        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Order Source</th>
                            <th class="text-end">Total Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ordersBySource as $source)
                            <tr>
                                <td class="fw-semibold">
                                    {{ ucfirst($source->order_source) }}
                                </td>
                                <td class="text-end">
                                    {{ $source->total }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    No confirmed orders yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Monthly Sales Chart --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">Monthly Sales Revenue</h5>
            <p class="text-muted small mb-0">
                
            </p>
        </div>

        <div class="card-body px-4">
            <div style="height: 350px;">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const salesLabels = @json($salesLabels);
        const salesData = @json($salesData);

        const ctx = document.getElementById('monthlySalesChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Revenue',
                    data: salesData,
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID')
                                    .format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID')
                                    .format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush
