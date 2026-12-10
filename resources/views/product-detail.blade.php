
@extends('layouts.app')

@section('title', $product->name . ' | APEX ORCA')

@section('content')

    @php
        $productSizes = $product->productSizes;

        $hasPerSizeInventory = $productSizes->isNotEmpty();

        // Jika sudah memiliki stok per ukuran, gunakan data product_sizes.
        // Produk lama yang belum memiliki data stok per ukuran
        // tidak akan diasumsikan memiliki stok pada setiap ukurannya.
        if ($hasPerSizeInventory) {
            $sizeStocks = $productSizes->map(function ($item) {
                return [
                    'size' => $item->size,
                    'stock' => (int) $item->stock,
                ];
            })->values();
        } else {
            $sizeStocks = collect($product->sizes ?? [])->map(function ($size) {
                return [
                    'size' => $size,
                    'stock' => 0,
                ];
            })->values();
        }

        $hasSizes = $sizeStocks->isNotEmpty();

        $totalStock = $hasPerSizeInventory
            ? $productSizes->sum('stock')
            : ($hasSizes ? 0 : (int) $product->stock);
    @endphp

    <section class="product-detail-page py-5">
        <div class="container">

            <div class="row g-5 align-items-start">

                {{-- Product Image --}}
                <div class="col-md-6">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid w-100">
                    @else
                        <div class="product-image-placeholder">
                            No Image
                        </div>
                    @endif
                </div>

                {{-- Product Information --}}
                <div class="col-md-6">

                    <p class="section-label">
                        {{ $product->category->name ?? 'APEX ORCA COLLECTION' }}
                    </p>

                    <h1 class="fw-bold">
                        {{ strtoupper($product->name) }}
                    </h1>

                    {{-- Price --}}
                    @if ($product->discount_price)
                        <p class="fs-4">
                            <span class="text-muted text-decoration-line-through">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>

                            <strong class="ms-2">
                                Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                            </strong>
                        </p>
                    @else
                        <p class="fs-4 fw-bold">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    @endif

                    {{-- Description --}}
                    <div class="mt-4">
                        <h5>PRODUCT DESCRIPTION</h5>
                        <p>
                            {{ $product->description ?: 'No description available.' }}
                        </p>
                    </div>

                    {{-- Stock Availability --}}
                    <div class="mt-4">
                        <p class="mb-2">
                            <strong>Total Stock:</strong>
                            {{ $totalStock }}
                        </p>

                        @if ($totalStock > 0)
                            <span class="badge bg-success">
                                IN STOCK
                            </span>
                        @else
                            <span class="badge bg-danger">
                                OUT OF STOCK
                            </span>
                        @endif
                    </div>

                    {{-- Size Selection --}}
                    @if ($hasSizes)
                        <div class="mt-4">

                            <label class="form-label fw-bold">
                                SELECT SIZE (Produk tersedia)
                            </label>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($sizeStocks as $item)
                                    <button type="button"
                                        class="btn btn-outline-dark size-button"
                                        data-size="{{ $item['size'] }}"
                                        data-stock="{{ $item['stock'] }}"
                                        onclick="selectSize(this)">

                                        {{ $item['size'] }}

                                        @if ($item['stock'] > 0)
                                            ({{ $item['stock'] }})
                                        @else
                                            (Habis)
                                        @endif

                                    </button>
                                @endforeach
                            </div>

                            <small id="sizeError" class="text-danger d-none mt-2">
                                Please select an available size.
                            </small>

                            @if (!$hasPerSizeInventory)
                                <small class="text-warning d-block mt-2">
                                    Stok per ukuran belum diatur. Silakan perbarui
                                    stok ukuran melalui halaman Admin Collections.
                                </small>
                            @endif

                        </div>
                    @else
                        <div class="mt-4">
                            <p class="text-muted mb-0">
                                Size information is not available for this product.
                            </p>
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="d-flex flex-wrap gap-3 mt-4">

                        @if ($totalStock > 0)
                            <button type="button"
                                id="orderButton"
                                onclick="orderViaWhatsApp()"
                                class="btn btn-success"
                                {{ $hasSizes ? 'disabled' : '' }}>

                                <i class="bi bi-whatsapp"></i>
                                ORDER VIA WHATSAPP
                            </button>
                        @else
                            <button type="button"
                                class="btn btn-secondary"
                                disabled>
                                OUT OF STOCK
                            </button>
                        @endif

                        <a href="{{ route('collections') }}" class="btn btn-dark">
                            BACK TO COLLECTIONS
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        let selectedSize = '';
        let selectedSizeStock = 0;

        const sizeStocks = @json($sizeStocks);
        const hasSizes = @json($hasSizes);
        const totalStock = @json($totalStock);

        function selectSize(button) {
            const stock = parseInt(button.dataset.stock);

            // Ukuran yang stoknya habis tidak bisa dipilih.
            if (stock <= 0) {
                return;
            }

            selectedSize = button.dataset.size;
            selectedSizeStock = stock;

            document.querySelectorAll('.size-button').forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-dark');
            });

            button.classList.remove('btn-outline-dark');
            button.classList.add('btn-primary');

            document.getElementById('sizeError').classList.add('d-none');

            const orderButton = document.getElementById('orderButton');

            if (orderButton) {
                orderButton.disabled = false;
            }
        }

        function orderViaWhatsApp() {
            if (totalStock <= 0) {
                return;
            }

            if (hasSizes && (!selectedSize || selectedSizeStock <= 0)) {
                document.getElementById('sizeError').classList.remove('d-none');
                return;
            }

            const productName = @json($product->name);

            let message =
                'Halo APEX ORCA, saya tertarik untuk memesan produk ' +
                productName;

            if (selectedSize) {
                message +=
                    ' dengan ukuran ' + selectedSize ;
                    // '. Stok tersedia: ' + selectedSizeStock;
            }

            message += '. Apakah produk ini masih tersedia?';

            const whatsappUrl =
                'https://wa.me/628788703809?text=' +
                encodeURIComponent(message);

            window.open(whatsappUrl, '_blank');
        }
    </script>

@endsection
