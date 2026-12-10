@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold">Order Detail</h1>
                <p class="text-muted mb-0">
                    {{ $order->order_number }}
                </p>
            </div>
            @if ($order->status === 'pending')
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmOrderModal">
                    <i class="fa-solid fa-check me-1"></i>
                    Konfirmasi Pesanan
                </button>
            @endif
            @if ($order->status === 'pending')
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                    <i class="fa-solid fa-xmark me-1"></i>
                    Batalkan Pesanan
                </button>
            @endif

            <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back
            </a>
        </div>

        <div class="row g-4">

            <div class="col-md-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        Customer Information
                    </div>

                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Name:</strong><br>
                            {{ $order->customer_name }}
                        </p>

                        <p class="mb-2">
                            <strong>WhatsApp:</strong><br>
                            {{ $order->customer_phone }}
                        </p>

                        <p class="mb-2">
                            <strong>Source:</strong><br>
                            {{ ucfirst($order->order_source) }}
                        </p>

                        <p class="mb-2">
                            <strong>Address:</strong><br>
                            {{ $order->customer_address ?: '-' }}
                        </p>

                        <p class="mb-0">
                            <strong>Notes:</strong><br>
                            {{ $order->notes ?: '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        Order Information
                    </div>

                    <div class="card-body">
                        <p>
                            <strong>Status:</strong>

                            @if ($order->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($order->status === 'confirmed')
                                <span class="badge bg-success">Confirmed</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </p>
                        @if ($order->status === 'cancelled')
                            <div class="alert alert-danger">
                                <h6 class="fw-bold mb-2">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    Pesanan Dibatalkan
                                </h6>

                                <p class="mb-0">
                                    <strong>Alasan Pembatalan:</strong><br>
                                    {{ $order->cancellation_reason ?: 'Tidak ada alasan pembatalan.' }}
                                </p>
                            </div>
                        @endif

                        <p>
                            <strong>Order Date:</strong><br>
                            {{ $order->created_at->format('d F Y, H:i') }}
                        </p>

                        <hr>

                        <h6 class="fw-bold mb-3">Products</h6>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Ukuran</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if ($item->product && $item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                                            alt="{{ $item->product_name }}"
                                                            style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                                            style="width: 65px; height: 65px; border-radius: 8px;">
                                                            <i class="fa-solid fa-image text-muted"></i>
                                                        </div>
                                                    @endif

                                                    <strong>{{ $item->product_name }}</strong>
                                                </div>
                                            </td>
                                            <td>{{ $item->size }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <h5 class="fw-bold">
                                Total:
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </h5>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

    @if ($order->status === 'pending')
        @php
            $stockInsufficient = false;
        @endphp

        <div class="modal fade" id="confirmOrderModal" tabindex="-1" aria-labelledby="confirmOrderModalLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="confirmOrderModalLabel">
                            Konfirmasi Pesanan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <i class="fa-solid fa-circle-check text-success" style="font-size: 48px;"></i>
                        </div>

                        <p class="text-center mb-3">
                            Apakah Anda yakin ingin mengonfirmasi pesanan
                            <strong>{{ $order->order_number }}</strong>?
                        </p>

                        <h6 class="fw-bold mb-3">Rincian Sisa Stok</h6>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Ukuran</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Pesanan</th>
                                        <th>Sisa Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        @php
                                            $currentStock = $item->product
                                                ? $item->product->productSizes->firstWhere('size', $item->size)
                                                        ?->stock ?? 0
                                                : 0;

                                            $remainingStock = $currentStock - $item->quantity;

                                            if ($remainingStock < 0) {
                                                $stockInsufficient = true;
                                            }
                                        @endphp

                                        <tr>
                                            <td>{{ $item->product_name }}</td>
                                            <td>{{ $item->size }}</td>
                                            <td>{{ $currentStock }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>
                                                @if ($remainingStock < 0)
                                                    <strong class="text-danger">
                                                        {{ $remainingStock }}
                                                        <br>
                                                        <small>
                                                            Stok kurang {{ abs($remainingStock) }}
                                                        </small>
                                                    </strong>
                                                @else
                                                    <strong class="text-success">
                                                        {{ $remainingStock }}
                                                    </strong>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($stockInsufficient)
                            <div class="alert alert-danger mb-2">
                                <i class="fa-solid fa-circle-exclamation me-1"></i>
                                <strong>Stok tidak mencukupi!</strong>
                                Pesanan belum bisa dikonfirmasi. Periksa kembali stok produk.
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                Stok akan otomatis dikurangi setelah pesanan dikonfirmasi.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success" {{ $stockInsufficient ? 'disabled' : '' }}>
                                <i class="fa-solid fa-check me-1"></i>
                                Ya, Konfirmasi
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endif

    @if ($order->status === 'pending')
        <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="cancelOrderModalLabel">
                            Batalkan Pesanan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="modal-body">
                            <p>
                                Apakah Anda yakin ingin membatalkan pesanan
                                <strong>{{ $order->order_number }}</strong>?
                            </p>

                            <div class="alert alert-warning">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                Stok produk tidak akan berubah.
                            </div>

                            <div class="mb-3">
                                <label for="cancellation_reason" class="form-label fw-semibold">
                                    Alasan Pembatalan
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" rows="3"
                                    placeholder="Masukkan alasan pembatalan..." required>{{ old('cancellation_reason') }}</textarea>

                                @error('cancellation_reason')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Kembali
                            </button>

                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-xmark me-1"></i>
                                Ya, Batalkan Pesanan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endif

@endsection
