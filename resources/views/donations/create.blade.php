<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .item-row { margin-bottom: 1rem; }
        .remove-item { display: none; }
        .item-row:first-child .remove-item { display: none !important; }
        .item-row:not(.d-none) .remove-item { display: block; }
    </style>
</head>
<body class="antialiased bg-light min-vh-100">
    @include('layouts.navigation')

    <div class="container-fluid py-4">
        {{-- @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif --}}

        <h2 class="fs-5 text-muted">Create Donation</h2>

        <div id="error-message" class="alert alert-danger d-none"></div>

        <form id="donation-form" method="POST" action="{{ route('donations.store') }}">
            @csrf
           <div class="row mb-3">
    <!-- Donor Combo Box -->
    <div class="col-md-4">
        <label for="user_id" class="form-label">Select Donor</label>
        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
            <option value="">Select Donor</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} 
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Transaction Date -->
    <div class="col-md-4">
        <label for="transaction_date" class="form-label">Transaction Date</label>
        <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required>
        @error('transaction_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>


            <div id="items-container">
                <div class="item-row row mb-3" data-index="0">
                    <div class="col-md-4">
                        <label class="form-label">Product 1</label>
                        <select name="items[0][product_id]" class="form-select @error('items.0.product_id') is-invalid @enderror">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }} (Stock: {{ $product->inventory->quantity ?? 0 }})</option>
                            @endforeach
                        </select>
                        @error('items.0.product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Quantity 1</label>
                        <input type="number" min="1" class="form-control quantity @error('items.0.quantity') is-invalid @enderror" name="items[0][quantity]" value="{{ old('items.0.quantity') }}">
                        @error('items.0.quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger remove-item w-100">Remove</button>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <button type="button" id="add-item" class="btn btn-outline-secondary">Add More Items </button>
            </div>

            <button type="submit" class="btn btn-primary">Submit Donation</button>
            <a href="{{ route('donations.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let itemIndex = 1;
        const maxItems = 10;

        // Add new item row
        document.getElementById('add-item').addEventListener('click', function() {
            const visibleRows = document.querySelectorAll('.item-row:not(.d-none)').length;
            // if (visibleRows >= maxItems) {
            //     alert('Maximum 10 items per donation.');
            //     return;
            // }

            const container = document.getElementById('items-container');
            const template = container.querySelector('.item-row');
            if (!template) return;

            const newRow = template.cloneNode(true);
            newRow.dataset.index = itemIndex;
            newRow.querySelector('.form-label').textContent = `Product ${itemIndex + 1}`;
            newRow.querySelector('select').name = `items[${itemIndex}][product_id]`;
            newRow.querySelector('input').name = `items[${itemIndex}][quantity]`;
            newRow.querySelector('select').value = '';
            newRow.querySelector('input').value = '';
            container.appendChild(newRow);
            itemIndex++;
        });

        // Remove item row
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                const row = e.target.closest('.item-row');
                if (document.querySelectorAll('.item-row:not(.d-none)').length > 1) {
                    row.remove();
                }
            }
        });

        // Handle form submission with AJAX
        document.getElementById('donation-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const errorDiv = document.getElementById('error-message');
            errorDiv.classList.add('d-none');
            errorDiv.textContent = '';

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = '{{ route('donations.index') }}';
                } else {
                    errorDiv.textContent = data.message || 'An error occurred. Please try again.';
                    errorDiv.classList.remove('d-none');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorDiv.textContent = 'A network error occurred. Please try again.';
                errorDiv.classList.remove('d-none');
            });
        });
    </script>
</body>
</html>