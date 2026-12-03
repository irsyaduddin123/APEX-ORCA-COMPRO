@extends('layouts.app')

@section('title', 'Gallery | APEX ORCA')

@section('content')

<section class="gallery-page">
    <div class="container">

        <div class="gallery-page-header">
            <p class="section-label">APEX ORCA GALLERY</p>
            <h1>CAPTURE THE <span>MOMENT.</span></h1>
            <p>
                Explore our latest collections, products, and moments
                behind APEX ORCA.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($galleries as $gallery)
                <div class="col-md-4">
                    <div class="gallery-card">
                        <div class="gallery-image">
                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                alt="{{ $gallery->title }}"
                            >
                        </div>

                        <div class="gallery-info">
                            <h4>{{ $gallery->title }}</h4>

                            @if ($gallery->description)
                                <p>{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No gallery photos available yet.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $galleries->links() }}
        </div>

    </div>
</section>

@endsection