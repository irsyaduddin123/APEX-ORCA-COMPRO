
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">Welcome back to APEX ORCA Administration Panel.</p>
    </div>

    <div class="row g-4">

        <!-- Total Collections -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Collections</p>
                        <h2 class="fw-bold mb-0">03</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fs-4">▦</i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Gallery -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Gallery</p>
                        <h2 class="fw-bold mb-0">00</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fs-4">▧</i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Messages -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Total Messages</p>
                        <h2 class="fw-bold mb-0">00</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fs-4">✉</i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Accounts -->
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-2">Admin Accounts</p>
                        <h2 class="fw-bold mb-0">01</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                        <i class="fs-4">♙</i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Welcome Panel -->
    <div class="card border-0 shadow-sm mt-4 p-4">
        <h5 class="fw-bold">Welcome to APEX ORCA</h5>
        <p class="text-muted mb-0">
            Manage your company profile, collections, gallery,
            messages, and website settings from one place.
        </p>
    </div>


    <!-- Recent Activities -->
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">Recent Activities</h5>
            <small class="text-muted">Latest website management activities</small>
        </div>

        <div class="card-body px-4">

            <div class="d-flex align-items-center py-3 border-bottom">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                    <i>▦</i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">Dashboard Accessed</h6>
                    <small class="text-muted">
                        Administrator accessed the dashboard.
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center py-3 border-bottom">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                    <i>⚙</i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">Website Management</h6>
                    <small class="text-muted">
                        APEX ORCA administration panel is ready.
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center py-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                    <i>✓</i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">System Ready</h6>
                    <small class="text-muted">
                        Admin dashboard has been initialized.
                    </small>
                </div>
            </div>

        </div>
    </div>


@endsection
