@extends('layouts.app')

@section('title', 'Collections | APEX ORCA')

@section('content')

    <section class="collections-page">
        <div class="container">

            <div class="collections-page-heading">
                <p class="section-label">APEX ORCA COLLECTIONS</p>

                <h1>
                    MADE FOR<br>
                    EVERY MOVEMENT.
                </h1>

                <p>
                    Explore our sportswear categories, designed to
                    support your performance and active lifestyle.
                </p>
            </div>

            {{-- Categories --}}
            <div class="collections-page-grid">

                @forelse ($categories as $category)
                    <div class="collection-page-card">

                        @if ($category->products->first()?->image)
                            <img src="{{ asset('storage/' . $category->products->first()->image) }}"
                                alt="{{ $category->name }}">
                        @else
                            <div class="collection-page-placeholder">
                                <span>{{ strtoupper($category->name) }}</span>
                            </div>
                        @endif

                        <div class="collection-page-info">
                            <h2>{{ strtoupper($category->name) }}</h2>

                            <p>
                                {{ $category->description ?: 'Explore our ' . $category->name . ' collection.' }}
                            </p>

                            <p>
                                {{ $category->products->count() }} Products
                            </p>
                        </div>

                    </div>
                @empty
                    <p>No collections available yet.</p>
                @endforelse

            </div>

            {{-- Category Filter --}}
            <div class="collection-filter mt-5">

                <p class="section-label">FILTER BY CATEGORY</p>

                <div class="d-flex flex-wrap gap-2 mt-3">

                    <a href="{{ route('collections', array_filter([
                        'search' => $search,
                        'sort' => $sort,
                    ])) }}"
                        class="btn {{ !$selectedCategory ? 'btn-primary' : 'btn-outline-light' }}">
                        All Products
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('collections', array_filter([
                            'category' => $category->slug,
                            'search' => $search,
                            'sort' => $sort,
                        ])) }}"
                            class="btn {{ $selectedCategory === $category->slug ? 'btn-primary' : 'btn-outline-light' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach

                </div>

            </div>

            {{-- Products --}}
            <div class="mt-5">

                <p class="section-label">OUR PRODUCTS</p>
                <h2>EXPLORE THE COLLECTION</h2>

                {{-- Search and Sorting --}}
                <form action="{{ route('collections') }}" method="GET" class="mt-4">
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">

                    <div class="row g-3">

                        <div class="col-md-8">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search products..."
                                value="{{ $search }}">
                        </div>

                        <div class="col-md-4">
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>
                                    Newest Products
                                </option>

                                <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>
                                    Price: Low to High
                                </option>

                                <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>
                                    Price: High to Low
                                </option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        Search
                    </button>

                    <a href="{{ route('collections') }}"
                        class="btn btn-outline-light mt-3">
                        Reset
                    </a>
                </form>

                {{-- Product List --}}
                <div class="row g-4 mt-3">

                    @forelse ($products as $product)
                        <div class="col-md-4 col-lg-3">

                            <div class="product-card">

                                <a href="{{ route('product.detail', $product->slug) }}"
                                    class="product-card text-decoration-none d-block">

                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="img-fluid w-100">
                                    @else
                                        <div class="product-image-placeholder">
                                            No Image
                                        </div>
                                    @endif

                                    <div class="product-info mt-3">

                                        <p class="text-muted small mb-1">
                                            {{ $product->category->name ?? 'Collection' }}
                                        </p>

                                        <h5>{{ $product->name }}</h5>

                                        @if ($product->discount_price)
                                            <p>
                                                <span class="text-decoration-line-through text-muted">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </span>

                                                <strong class="ms-2">
                                                    Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                                </strong>
                                            </p>
                                        @else
                                            <strong>
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </strong>
                                        @endif

                                        @if ($product->description)
                                            <p class="text-muted small mt-2">
                                                {{ $product->description }}
                                            </p>
                                        @endif

                                        <span class="small fw-bold">VIEW DETAILS →</span>

                                    </div>
                                </a>

                            </div>
                        </div>

                    @empty
                        <div class="col-12">
                            <p>No products found.</p>
                        </div>
                    @endforelse

                </div>

            </div>

        </div>
    </section>

@endsection
