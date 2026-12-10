
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold">Gallery</h4>
            <p class="text-muted mb-0">Manage APEX ORCA gallery photos.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header fw-bold">
            Add New Photo
        </div>

        <div class="card-body">
            <form action="{{ route('admin.gallery.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Photo Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Enter photo title">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*"
                           required>
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Photo
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">
            Gallery Photos
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th width="120">Photo</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($galleries as $gallery)
                            <tr>
                                <td>{{ $galleries->firstItem() + $loop->index }}</td>

                                <td>
                                    <img src="{{ asset('storage/' . $gallery->image) }}"
                                         alt="{{ $gallery->title }}"
                                         width="90"
                                         height="65"
                                         style="object-fit: cover;">
                                </td>

                                <td>{{ $gallery->title ?? '-' }}</td>

                                <td>{{ $gallery->description ?? '-' }}</td>

                                <td>
                                    @if ($gallery->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.gallery.status', $gallery->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-warning mb-1">
                                            Toggle Status
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                                       class="btn btn-sm btn-primary mb-1">
                                        <i class="nav icon fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger mb-1">
                                            <i class="nav icon fa fa-trash"></i> 
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada foto Gallery.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $galleries->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
