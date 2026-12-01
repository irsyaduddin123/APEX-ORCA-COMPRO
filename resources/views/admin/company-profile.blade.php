@extends('admin.layouts.app')

@section('title', 'Company Profile')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Company Profile</h2>
        <p class="text-muted">
            Manage your APEX ORCA company information.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white p-4">
            <h5 class="fw-bold mb-0">Company Information</h5>
        </div>

        <div class="card-body p-4">


            <form action="{{ route('admin.company-profile.update') }}" method="POST">
                @csrf
                @method('PUT')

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

                <div class="mb-3">
                    <label class="form-label fw-semibold">Company Name</label>
                    <input type="text" name="company_name" class="form-control"
                        value="{{ old('company_name', $profile->company_name) }}" placeholder="Company Name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tagline</label>
                    <input type="text" name="tagline" class="form-control"
                        value="{{ old('tagline', $profile->tagline) }}" placeholder="Company Tagline">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">About Company</label>
                    <textarea name="about" class="form-control" rows="5" placeholder="Write your company description...">{{ old('about', $profile->about) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}"
                        placeholder="Enter company email">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Phone / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}"
                        placeholder="Enter phone number">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Enter company address">{{ old('address', $profile->address) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Save Changes
                </button>
            </form>


        </div>
    </div>

@endsection
