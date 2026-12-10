@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold">Collections</h1>
                <p class="text-muted mb-0">
                    Manage product categories and products.
                </p>
            </div>
        </div>

        {{-- Categories --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Product Categories</h5>

                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fas fa-plus me-1"></i> Add Category
                </button>
            </div>

            <div class="card-body">
                @if ($categories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th>Category Name</th>
                                    <th>Slug</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $key => $category)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td class="fw-semibold">{{ $category->name }}</td>
                                        <td>{{ $category->slug }}</td>
                                        <td>{{ $category->description ?? '-' }}</td>
                                        <td>
                                            @if ($category->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editCategory{{ $category->id }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>

                                            <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.categories.status', $category->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-sm {{ $category->is_active ? 'btn-secondary' : 'btn-success' }}">
                                                    {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No categories available yet.</p>
                @endif
            </div>
        </div>

        {{-- Products --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Products</h5>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus me-1"></i> Add Product
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" width="55"
                                                height="55" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>
                                        @if ($product->discount_price)
                                            <span class="text-muted text-decoration-line-through">
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </span>
                                            <br>
                                            <strong>
                                                Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                            </strong>
                                        @else
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $totalStock = $product->productSizes->sum('stock');
                                        @endphp

                                        <strong>{{ $totalStock }}</strong>

                                        @if ($product->productSizes->isNotEmpty())
                                            <div class="mt-1">
                                                @foreach ($product->productSizes as $item)
                                                    <small class="d-block text-muted">
                                                        {{ $item->size }}: {{ $item->stock }} pcs
                                                    </small>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif

                                        {{-- Toggle Product Status --}}
                                        <form action="{{ route('admin.products.status', $product->id) }}" method="POST"
                                            class="mt-2">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $product->is_active ? 'btn-secondary' : 'btn-success' }}">
                                                {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editProductModal{{ $product->id }}">
                                                <i class="fas fa-edit"></i>Edit
                                            </button>

                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        No products available yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- Edit Category Modals --}}
    @foreach ($categories as $category)
        <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $category->name }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Edit Product Modals --}}
    @foreach ($products as $product)
        <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price (Rp)</label>
                                    <input type="number" name="price" class="form-control"
                                        value="{{ $product->price }}" min="0" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Discount Price (Rp)</label>
                                    <input type="number" name="discount_price" class="form-control"
                                        value="{{ $product->discount_price }}" min="0">
                                </div>
                            </div>


                            {{-- Stock per Size --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Size & Stock</label>

                                @php
                                    $existingSizes = $product->productSizes->isNotEmpty()
                                        ? $product->productSizes
                                        : collect($product->sizes ?? [])->map(function ($size) {
                                            return (object) [
                                                'size' => $size,
                                                'stock' => 0,
                                            ];
                                        });
                                @endphp

                                <div class="size-stock-container" data-next-index="{{ $existingSizes->count() }}">

                                    @foreach ($existingSizes as $index => $item)
                                        <div class="row g-2 mb-2 size-stock-row">
                                            <div class="col-6">
                                                <input type="text" name="sizes[{{ $index }}][size]"
                                                    class="form-control" value="{{ $item->size }}"
                                                    placeholder="Contoh: S atau 120 cm" required>
                                            </div>

                                            <div class="col-4">
                                                <input type="number" name="sizes[{{ $index }}][stock]"
                                                    class="form-control" value="{{ $item->stock }}" min="0"
                                                    placeholder="Stok" required>
                                            </div>

                                            <div class="col-2">
                                                <button type="button" class="btn btn-danger w-100 remove-size-row">
                                                    <i class="fas fa-trash">Delete</i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>

                                <button type="button" class="btn btn-sm btn-outline-primary add-size-row mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Size
                                </button>

                                <small class="text-muted d-block mt-2">
                                    Masukkan ukuran dan stok masing-masing ukuran.
                                    Contoh: S, M, L atau 120 cm, 130 cm.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Current Image</label>
                                @if ($product->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $product->image) }}" width="100"
                                            class="rounded">
                                    </div>
                                @endif

                                <label class="form-label">Replace Image (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4" class="form-control">{{ $product->description }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Add Category Modal --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Add New Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter category name"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Enter category description"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Add Product Modal --}}
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Add New Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price (Rp)</label>
                                <input type="number" name="price" class="form-control" min="0" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Discount Price (Rp)</label>
                                <input type="number" name="discount_price" class="form-control" min="0">
                            </div>
                        </div>


                        {{-- Stock per Size --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Size & Stock</label>

                            <div class="size-stock-container" data-next-index="1">
                                <div class="row g-2 mb-2 size-stock-row">
                                    <div class="col-6">
                                        <input type="text" name="sizes[0][size]" class="form-control"
                                            placeholder="Contoh: S atau 120 cm" required>
                                    </div>

                                    <div class="col-4">
                                        <input type="number" name="sizes[0][stock]" class="form-control"
                                            placeholder="Stok" min="0" value="0" required>
                                    </div>

                                    <div class="col-2">
                                        <button type="button" class="btn btn-danger w-100 remove-size-row">
                                            <i class="fas fa-trash">Delete</i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-primary add-size-row mt-2">
                                <i class="fas fa-plus me-1"></i> Add Size
                            </button>

                            <small class="text-muted d-block mt-2">
                                Masukkan ukuran dan stok masing-masing ukuran.
                                Contoh: S, M, L atau 120 cm, 130 cm.
                            </small>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('click', function(event) {

            // Tambah ukuran
            const addButton = event.target.closest('.add-size-row');

            if (addButton) {
                const wrapper = addButton.closest('.mb-3');
                const container = wrapper.querySelector('.size-stock-container');

                let index = parseInt(container.dataset.nextIndex || 0);

                container.dataset.nextIndex = index + 1;

                const row = document.createElement('div');

                row.className = 'row g-2 mb-2 size-stock-row';

                row.innerHTML = `
                <div class="col-6">
                    <input type="text"
                        name="sizes[${index}][size]"
                        class="form-control"
                        placeholder="Contoh: S atau 120 cm"
                        required>
                </div>

                <div class="col-4">
                    <input type="number"
                        name="sizes[${index}][stock]"
                        class="form-control"
                        placeholder="Stok"
                        min="0"
                        value="0"
                        required>
                </div>

                <div class="col-2">
                    <button type="button"
                        class="btn btn-danger w-100 remove-size-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;

                container.appendChild(row);
            }

            // Hapus ukuran
            const removeButton = event.target.closest('.remove-size-row');

            if (removeButton) {
                const container = removeButton.closest('.size-stock-container');
                const rows = container.querySelectorAll('.size-stock-row');
                const currentRow = removeButton.closest('.size-stock-row');

                if (rows.length > 1) {
                    currentRow.remove();
                } else {
                    currentRow.querySelectorAll('input').forEach(input => {
                        input.value = input.type === 'number' ? 0 : '';
                    });
                }
            }
        });
    </script>


@endsection
