@extends('layouts.app')

@section('title', $product->name . ' | APEX ORCA')

@section('content')

    <section class="product-detail-page py-5">
        <div class="container">

            <div class="row g-5 align-items-start">

                {{-- Product Image --}}
                <div class="col-md-6">

                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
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

                    <div class="mt-4">
                        <h5>PRODUCT DESCRIPTION</h5>

                        <p>
                            {{ $product->description ?: 'No description available.' }}
                        </p>
                    </div>

                    <div class="mt-4">
                        <p>
                            <strong>Stock:</strong>
                            {{ $product->stock }}
                        </p>
                    </div>

                    {{-- Size Selection --}}

                    {{-- Size Selection --}}
                    <div class="mt-4">
                        <label class="form-label fw-bold">SELECT SIZE</label>

                        <div class="d-flex flex-wrap gap-2">
                            {{-- Size Selection --}}
                            @if (!empty($product->sizes))
                                <div class="mt-4">
                                    <label class="form-label fw-bold">SELECT SIZE</label>

                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($product->sizes as $size)
                                            <button type="button" class="btn btn-outline-dark size-button"
                                                onclick="selectSize(this, '{{ $size }}')">
                                                {{ $size }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <small id="sizeError" class="text-danger d-none mt-2">
                                        Please select a size first.
                                    </small>
                                </div>
                            @else
                                <div class="mt-4">
                                    <p class="text-muted mb-0">
                                        Size information is not available for this product.
                                    </p>
                                </div>
                            @endif
                        </div>

                        <small id="sizeError" class="text-danger d-none mt-2">
                            Please select a size first.
                        </small>
                    </div>


                    {{-- Action Buttons --}}
                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <button type="button" onclick="orderViaWhatsApp()" class="btn btn-success">

                            <i class="bi bi-whatsapp"></i>
                            ORDER VIA WHATSAPP

                        </button>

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

        const availableSizes = @json($product->sizes ?? []);

        function selectSize(button, size) {
            selectedSize = size;

            document.querySelectorAll('.size-button').forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-dark');
            });

            button.classList.remove('btn-outline-dark');
            button.classList.add('btn-primary');

            document.getElementById('sizeError').classList.add('d-none');
        }

        function orderViaWhatsApp() {
            if (availableSizes.length > 0 && !selectedSize) {
                document.getElementById('sizeError').classList.remove('d-none');
                return;
            }

            const productName = @json($product->name);

            let message =
                'Halo APEX ORCA, saya tertarik untuk memesan produk ' +
                productName;

            if (selectedSize) {
                message += ' dengan ukuran ' + selectedSize;
            }

            message += '. Apakah produk ini masih tersedia?';

            const whatsappUrl =
                'https://wa.me/6287888703809?text=' +
                encodeURIComponent(message);

            window.open(whatsappUrl, '_blank');
        }
    </script>


@endsection
