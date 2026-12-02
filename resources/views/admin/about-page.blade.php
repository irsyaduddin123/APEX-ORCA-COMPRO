
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Manage About Page</h4>
        <p class="text-muted">
            Atur konten halaman About APEX ORCA.
        </p>
    </div>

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

    <form action="{{ route('admin.about-page.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header fw-bold">
                About Page Content
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Page Label</label>
                    <input type="text"
                           name="about_page_label"
                           class="form-control"
                           value="{{ old('about_page_label', $profile->about_page_label) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Heading</label>
                    <input type="text"
                           name="about_page_heading"
                           class="form-control"
                           value="{{ old('about_page_heading', $profile->about_page_heading) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Paragraph 1</label>
                    <textarea name="about_page_description"
                              class="form-control"
                              rows="4">{{ old('about_page_description', $profile->about_page_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Paragraph 2</label>
                    <textarea name="about_page_paragraph2"
                              class="form-control"
                              rows="4">{{ old('about_page_paragraph2', $profile->about_page_paragraph2) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Paragraph 3</label>
                    <textarea name="about_page_paragraph3"
                              class="form-control"
                              rows="4">{{ old('about_page_paragraph3', $profile->about_page_paragraph3) }}</textarea>
                </div>

            </div>
        </div>

        <div class="text-end mb-4">
            <button type="submit" class="btn btn-primary px-4">
                Save Changes
            </button>
        </div>

    </form>

</div>
@endsection
