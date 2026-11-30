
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

        <div class="collections-page-grid">

            <div class="collection-page-card">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48"
                     alt="Training Wear">

                <div class="collection-page-info">
                    <h2>TRAINING WEAR</h2>
                    <p>Designed for strength and performance.</p>
                </div>
            </div>

            <div class="collection-page-card">
                <img src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5"
                     alt="Running Wear">

                <div class="collection-page-info">
                    <h2>RUNNING WEAR</h2>
                    <p>Move freely. Go beyond your limits.</p>
                </div>
            </div>

            <div class="collection-page-card">
                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f"
                     alt="Lifestyle Wear">

                <div class="collection-page-info">
                    <h2>LIFESTYLE WEAR</h2>
                    <p>Sport-inspired style for everyday life.</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
