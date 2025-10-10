{{-- resources/views/products/index.blade.php - List with delete forms --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-5 text-muted">Products</h2>
    </x-slot>

    @can('create', \App\Models\Product::class)
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Product List</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
    </div>
    @endcan

    @if (session('success'))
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
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Pac Size</th>
                    <th style="text-align: center">Unit Price</th>
                    <th style="text-align: center">Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ Str::limit($product->description, 50) }}</td>
                    <td style="text-align: right">${{ number_format($product->unit_price, 2) }}</td>
                    <td style="text-align: center">
                        <span class="badge {{ $product->inventory->quantity < 5 ? 'bg-warning' : 'bg-success' }}">
                            {{ $product->inventory->quantity ?? 0 }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            @can('update', $product)
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary me-2"> 
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            @endcan

                            @can('delete', $product)
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</x-app-layout>