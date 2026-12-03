@extends('layouts.app')

@section('title', ($profile->company_name ?? 'APEX ORCA') . ' | ' . ($profile->tagline ?? 'MOVE BEYOND LIMITS.'))

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section" id="home">

        @if ($profile->hero_image)
            <div class="hero-section-image" style="background-image: url('{{ asset('storage/' . $profile->hero_image) }}');">
            </div>
        @endif
        <div class="hero-overlay"></div>

        <div class="container hero-container">

            <div class="hero-content">

                <span class="hero-label">
                    {{ $profile->hero_label ?? 'PERFORMANCE SPORTSWEAR' }}
                </span>

                <h1>
                    {{ $profile->tagline ?? 'MOVE BEYOND LIMITS.' }}
                </h1>

                <p>
                    {{ $profile->hero_description ?? 'Designed for movement. Built for performance. Made for those who never stop.' }}
                </p>

                <div class="hero-buttons">

                    <a href="#collections" class="btn-primary-custom">
                        EXPLORE COLLECTION
                    </a>

                    <a href="#about" class="btn-outline-custom">
                        DISCOVER MORE
                    </a>

                </div>

            </div>

            <div class="hero-bottom-text">
                <span>{{ $profile->company_name ?? 'APEX ORCA' }}</span>
                <span>EST. PERFORMANCE</span>
                <span>01 / 04</span>
            </div>

        </div>

    </section>


    {{-- ABOUT SECTION --}}
    <section class="about-section" id="about">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="about-image">

                        <img src="{{ $profile->about_image
                            ? asset('storage/' . $profile->about_image)
                            : 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48' }}"
                            alt="{{ $profile->company_name ?? 'APEX ORCA' }} Sportswear">

                        <div class="about-image-label">
                            <span>{{ $profile->company_name ?? 'APEX ORCA' }}</span>
                            <strong>01</strong>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="about-content">

                        <span class="section-label">
                            WHO WE ARE
                        </span>

                        <h2>
                            {{ $profile->about_heading ?? 'BUILT TO PERFORM. DESIGNED TO MOVE.' }}
                        </h2>

                        <p>
                            {{ $profile->about ?? 'APEX ORCA is a sportswear brand committed to creating apparel that combines performance, comfort, and modern style.' }}
                        </p>

                        <p>
                            {{ $profile->about_second ?? 'We believe every movement represents an opportunity to push beyond limits. Our mission is to support every individual in their journey toward excellence.' }}
                        </p>

                        <a href="{{ route('about') }}" class="btn btn-primary">
                            LEARN MORE
                            <span>→</span>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- COLLECTIONS SECTION --}}
    <section class="collections-section" id="collections">

        <div class="container">

            <div class="collections-header">

                <div>
                    <span class="section-label">
                        EXPLORE OUR PRODUCTS
                    </span>

                    <h2>
                        OUR <span>COLLECTIONS.</span>
                    </h2>
                </div>

                <p>
                    Performance meets style.
                    Discover apparel designed
                    to move with you.
                </p>

            </div>

            <div class="row g-4">

                {{-- TRAINING WEAR --}}
                <div class="col-lg-4 col-md-6">

                    <a href="#" class="collection-card">

                        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48" alt="Training Wear">

                        <div class="collection-overlay">

                            <span>01 / TRAINING</span>

                            <h3>TRAINING<br>WEAR.</h3>

                            <div class="collection-arrow">
                                EXPLORE <span>↗</span>
                            </div>

                        </div>

                    </a>

                </div>

                {{-- RUNNING WEAR --}}
                <div class="col-lg-4 col-md-6">

                    <a href="#" class="collection-card">

                        <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5" alt="Running Wear">

                        <div class="collection-overlay">

                            <span>02 / RUNNING</span>

                            <h3>RUNNING<br>WEAR.</h3>

                            <div class="collection-arrow">
                                EXPLORE <span>↗</span>
                            </div>

                        </div>

                    </a>

                </div>

                {{-- LIFESTYLE WEAR --}}
                <div class="col-lg-4 col-md-6">

                    <a href="#" class="collection-card">

                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f" alt="Lifestyle Wear">

                        <div class="collection-overlay">

                            <span>03 / LIFESTYLE</span>

                            <h3>LIFESTYLE<br>WEAR.</h3>

                            <div class="collection-arrow">
                                EXPLORE <span>↗</span>
                            </div>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- WHY CHOOSE US --}}
    <section class="why-section">

        <div class="container">

            <div class="why-header">

                <span class="section-label">
                    THE APEX ORCA DIFFERENCE
                </span>

                <h2>
                    BUILT DIFFERENT.<br>
                    <span>MADE TO PERFORM.</span>
                </h2>

                <p>
                    We believe sportswear should do more
                    than just look good. It should support
                    every move, every challenge, and
                    every ambition.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <span class="why-number">01</span>
                        <h3>PERFORMANCE<br>DRIVEN.</h3>
                        <p>
                            Designed to support your
                            movement and help you
                            perform at your best.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <span class="why-number">02</span>
                        <h3>PREMIUM<br>COMFORT.</h3>
                        <p>
                            Comfort-focused apparel
                            for training, running,
                            and everyday activities.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <span class="why-number">03</span>
                        <h3>MODERN<br>DESIGN.</h3>
                        <p>
                            Modern athletic aesthetics
                            that combine sport and
                            everyday lifestyle.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="why-card">
                        <span class="why-number">04</span>
                        <h3>QUALITY<br>MATERIALS.</h3>
                        <p>
                            Carefully selected materials
                            with attention to quality
                            and durability.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- Gallery Section --}}
    <section class="gallery-section">
        <div class="container">

            <div class="gallery-section-header">
                <div>
                    <p class="section-label">APEX ORCA GALLERY</p>
                    <h2>CAPTURE THE <span>MOMENT.</span></h2>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($galleries as $gallery)
                    <div class="col-md-4">
                        <div class="gallery-card">

                            <div class="gallery-image">
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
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
                    <div class="col-12">
                        <p class="text-muted">
                            Gallery photos will be available soon.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>


    {{-- CONTACT SECTION --}}
    <section class="contact-section" id="contact">

        <div class="container">

            <div class="contact-content">

                <p class="section-label">GET IN TOUCH</p>

                <h2>
                    {{ $profile->home_contact_heading ?? "LET'S MOVE BEYOND LIMITS." }}
                </h2>

                <p>
                    {{ $profile->home_contact_description ?? "Have a question or want to know more about APEX ORCA? We'd love to hear from you." }}
                </p>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->phone ?? '6281234567890') }}"
                    target="_blank" class="btn btn-primary">
                    CONTACT US
                </a>

            </div>

        </div>

    </section>

@endsection
