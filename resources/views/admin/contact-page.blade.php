
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Manage Contact Page</h4>
        <p class="text-muted">
            Atur informasi kontak APEX ORCA.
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

    <form action="{{ route('admin.contact-page.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header fw-bold">
                Contact Page Content
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Contact Heading</label>
                    <input type="text"
                           name="contact_heading"
                           class="form-control"
                           value="{{ old('contact_heading', $profile->contact_heading) }}"
                           placeholder="LET'S CONNECT. LET'S MOVE.">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Description</label>
                    <textarea name="contact_description"
                              class="form-control"
                              rows="4">{{ old('contact_description', $profile->contact_description) }}</textarea>
                </div>

                <hr>

                <h6 class="fw-bold mb-3">Contact Information</h6>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $profile->email) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">WhatsApp Number</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $profile->phone) }}"
                           placeholder="6281234567890">
                    <small class="text-muted">
                        Gunakan format nomor internasional tanpa tanda + atau spasi.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address / Location</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3">{{ old('address', $profile->address) }}</textarea>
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
