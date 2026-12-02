
@extends('layouts.app')

@section('title', 'About Us | ' . ($profile->company_name ?? 'APEX ORCA'))

@section('content')

<section class="about-page">
    <div class="container">

        <p class="section-label">
            {{ $profile->about_page_label ?? 'ABOUT APEX ORCA' }}
        </p>

        <h1>
            {{ $profile->about_page_heading ?? 'BUILT TO PERFORM. DESIGNED TO MOVE.' }}
        </h1>

        <div class="about-page-content">

            <p>
                {{ $profile->about_page_description ?? 'APEX ORCA is a sportswear brand dedicated to performance, comfort, and modern style.' }}
            </p>

            <p>
                {{ $profile->about_page_paragraph2 ?? 'We believe sportswear should support every movement, inspire confidence, and help people push beyond their limits.' }}
            </p>

            <p>
                {{ $profile->about_page_paragraph3 ?? 'Our vision is to create sportswear that combines functionality and contemporary design for every active lifestyle.' }}
            </p>

        </div>

    </div>
</section>

@endsection
