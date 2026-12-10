@extends('admin.layouts.app')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Pesanan gagal disimpan!</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold">Add Order</h1>
                <p class="text-muted mb-0">Create a new customer order.</p>
            </div>

            <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">
                Back
            </a>
        </div>

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    Customer Information
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="customer_phone" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Order Source</label>
                            <select name="order_source" class="form-select" required>
                                <option value="">Select Source</option>
                                <option value="offline">Offline</option>
                                <option value="shopee">Shopee</option>
                                <option value="tiktok">TikTok</option>
                                <option value="whatsapp">WhatsApp</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Customer Address</label>
                            <textarea name="customer_address" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    Order Products
                </div>


                <div class="card-body">

                    <div id="order-items">

                        <div class="row g-3 align-items-end order-item mb-3">

                            <div class="col-md-4">
                                <label class="form-label">Product</label>
                                <select name="items[0][product_id]" class="form-select product-select" required>
                                    <option value="">Select Product</option>

                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}"
                                            data-price="{{ $product->discount_price ?? $product->price }}"
                                            data-sizes="{{ $product->productSizes->map(
                                                    fn($size) => [
                                                        'size' => $size->size,
                                                        'stock' => $size->stock,
                                                    ],
                                                )->toJson() }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Size</label>
                                <select name="items[0][size]" class="form-select size-select" required disabled>
                                    <option value="">Select Size</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="items[0][quantity]" class="form-control quantity-input"
                                    min="1" value="1" required>
                                <small class="text-muted stock-info"></small>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Subtotal</label>
                                <input type="text" class="form-control subtotal-display" value="Rp 0" readonly>
                            </div>

                            <div class="col-md-1">
                                <button type="button" class="btn btn-outline-danger remove-item w-100" disabled>
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <input type="hidden" name="items[0][price]" class="price-input">

                        </div>

                    </div>

                    <button type="button" id="add-item" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Add Product
                    </button>

                    <div class="text-end mt-4">
                        <h5 class="fw-bold">
                            Total: <span id="grand-total">Rp 0</span>
                        </h5>
                    </div>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>
                Save Order
            </button>

        </form>

    </div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('order-items');
        const addButton = document.getElementById('add-item');
        const grandTotal = document.getElementById('grand-total');

        let itemIndex = 1;

        function formatRupiah(number) {
            return 'Rp ' + Number(number).toLocaleString('id-ID');
        }

        function updateTotal() {
            let total = 0;

            container.querySelectorAll('.order-item').forEach(row => {
                const price = Number(row.querySelector('.price-input').value) || 0;
                const quantity = Number(row.querySelector('.quantity-input').value) || 0;
                const subtotal = price * quantity;

                row.querySelector('.subtotal-display').value = formatRupiah(subtotal);
                total += subtotal;
            });

            grandTotal.textContent = formatRupiah(total);
        }

        function updateSizeOptions(row) {
            const productSelect = row.querySelector('.product-select');
            const sizeSelect = row.querySelector('.size-select');
            const quantityInput = row.querySelector('.quantity-input');
            const priceInput = row.querySelector('.price-input');
            const stockInfo = row.querySelector('.stock-info');

            const option = productSelect.selectedOptions[0];

            sizeSelect.innerHTML = '<option value="">Select Size</option>';
            quantityInput.value = 1;
            quantityInput.removeAttribute('max');
            priceInput.value = '';
            stockInfo.textContent = '';

            if (!option || !option.value) {
                sizeSelect.disabled = true;
                updateTotal();
                return;
            }

            priceInput.value = option.dataset.price;

            const sizes = JSON.parse(option.dataset.sizes || '[]');

            sizes.forEach(item => {
                const sizeOption = document.createElement('option');
                sizeOption.value = item.size;
                sizeOption.textContent = item.size + ' (Stock: ' + item.stock + ')';
                sizeOption.dataset.stock = item.stock;

                if (item.stock <= 0) {
                    sizeOption.disabled = true;
                }

                sizeSelect.appendChild(sizeOption);
            });

            sizeSelect.disabled = sizes.length === 0;

            updateTotal();
        }

        function updateQuantity(row) {
            const sizeSelect = row.querySelector('.size-select');
            const quantityInput = row.querySelector('.quantity-input');
            const stockInfo = row.querySelector('.stock-info');

            const selectedSize = sizeSelect.selectedOptions[0];

            if (!selectedSize || !selectedSize.value) {
                quantityInput.removeAttribute('max');
                stockInfo.textContent = '';
                updateTotal();
                return;
            }

            const stock = Number(selectedSize.dataset.stock);

            quantityInput.max = stock;
            stockInfo.textContent = 'Available stock: ' + stock;

            if (Number(quantityInput.value) > stock) {
                quantityInput.value = stock;
            }

            updateTotal();
        }

        function addNewRow() {
            const firstRow = container.querySelector('.order-item');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input, select').forEach(field => {
                field.name = field.name.replace(/\[\d+\]/, '[' + itemIndex + ']');

                if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                } else if (field.classList.contains('quantity-input')) {
                    field.value = 1;
                } else if (field.classList.contains('subtotal-display')) {
                    field.value = 'Rp 0';
                } else {
                    field.value = '';
                }
            });

            newRow.querySelector('.size-select').disabled = true;
            newRow.querySelector('.stock-info').textContent = '';
            newRow.querySelector('.remove-item').disabled = false;

            container.appendChild(newRow);
            itemIndex++;

            updateTotal();
        }

        container.addEventListener('change', function(event) {
            const row = event.target.closest('.order-item');

            if (!row) return;

            if (event.target.classList.contains('product-select')) {
                updateSizeOptions(row);
            }

            if (event.target.classList.contains('size-select')) {
                updateQuantity(row);
            }
        });

        container.addEventListener('input', function(event) {
            if (event.target.classList.contains('quantity-input')) {
                const row = event.target.closest('.order-item');
                updateQuantity(row);
            }
        });

        container.addEventListener('click', function(event) {
            const button = event.target.closest('.remove-item');

            if (button && container.querySelectorAll('.order-item').length > 1) {
                button.closest('.order-item').remove();
                updateTotal();
            }
        });

        addButton.addEventListener('click', addNewRow);

        updateTotal();
    });
</script>
