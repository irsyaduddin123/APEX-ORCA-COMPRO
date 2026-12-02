
@extends('layouts.app')

@section('title', 'Contact Us | ' . ($profile->company_name ?? 'APEX ORCA'))

@section('content')

<section class="contact-page">
    <div class="container">

        <p class="section-label">CONTACT {{ $profile->company_name ?? 'APEX ORCA' }}</p>

        <h1>
            {!! nl2br(e($profile->contact_heading ?? "LET'S CONNECT.\nLET'S MOVE.")) !!}
        </h1>

        <p class="contact-page-description">
            {{ $profile->contact_description ?? 'Have a question or want to know more about APEX ORCA? Get in touch with us.' }}
        </p>

        <div class="contact-page-details">

            <div class="contact-detail">
                <h3>EMAIL</h3>
                <p>
                    @if($profile?->email)
                        <a href="mailto:{{ $profile->email }}">
                            {{ $profile->email }}
                        </a>
                    @else
                        your-email@example.com
                    @endif
                </p>
            </div>

            <div class="contact-detail">
                <h3>WHATSAPP</h3>
                <p>
                    @if($profile?->phone)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->phone) }}"
                           target="_blank">
                            {{ $profile->phone }}
                        </a>
                    @else
                        +62 812-3456-7890
                    @endif
                </p>
            </div>

            <div class="contact-detail">
                <h3>LOCATION</h3>
                <p>
                    {{ $profile->address ?? 'Surabaya, Indonesia' }}
                </p>
            </div>

        </div>

    </div>
</section>

@endsection
