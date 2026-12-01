@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        <h4 class="fw-bold mb-4">Home Page Settings</h4>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.home-page.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- HERO SECTION --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">
                    Hero Section
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Hero Label</label>
                        <input type="text" name="hero_label" class="form-control"
                            value="{{ old('hero_label', $profile->hero_label) }}" placeholder="PERFORMANCE SPORTSWEAR">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hero Heading / Tagline</label>
                        <input type="text" name="tagline" class="form-control"
                            value="{{ old('tagline', $profile->tagline) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hero Description</label>
                        <textarea name="hero_description" class="form-control" rows="3">{{ old('hero_description', $profile->hero_description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hero Image</label>
                        <input type="file" name="hero_image" class="form-control" accept="image/*">

                        @if ($profile->hero_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $profile->hero_image) }}" alt="Hero Image"
                                    style="width: 200px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ABOUT PREVIEW --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">
                    About Preview
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">About Heading</label>
                        <input type="text" name="about_heading" class="form-control"
                            value="{{ old('about_heading', $profile->about_heading) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">About Description 1</label>
                        <textarea name="about" class="form-control" rows="4">{{ old('about', $profile->about) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">About Description 2</label>
                        <textarea name="about_second" class="form-control" rows="4">{{ old('about_second', $profile->about_second) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">About Image</label>
                        <input type="file" name="about_image" class="form-control" accept="image/*">

                        @if ($profile->about_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $profile->about_image) }}" alt="About Image"
                                    style="width: 200px; height: 120px; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- CONTACT PREVIEW --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">
                    Contact Preview
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Contact Heading</label>
                        <input type="text" name="home_contact_heading" class="form-control"
                            value="{{ old('home_contact_heading', $profile->home_contact_heading) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact Description</label>
                        <textarea name="home_contact_description" class="form-control" rows="3">{{ old('home_contact_description', $profile->home_contact_description) }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

        </form>
    </div>
@endsection
