@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold">📦 Inventory Dashboard</h2>
</div>

{{-- Success Message --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Dashboard Cards --}}
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm border-0 border-start border-primary border-5">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Products</h6>
                <h2 class="fw-bold">{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 border-start border-danger border-5">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Low Stock Alerts</h6>
                <h2 class="fw-bold text-danger">{{ $lowStockCount }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- Low Stock Alert --}}
@if($lowStocks->count() > 0)

<div class="alert alert-danger shadow-sm mb-4">
    <h5>⚠️ Critical Low Stock Warnings</h5>
    <hr>

    <ul class="mb-0">

        @foreach($lowStocks as $item)

        <li>
            <strong>{{ $item->product_name }}</strong>
            is down to only
            <span class="badge bg-danger">{{ $item->stock }}</span>
            items
            (Minimum: {{ $item->minimum_stock }})
        </li>

        @endforeach

    </ul>

</div>

@endif

<div class="row">

    <!-- Add Product Form -->
    <div class="col-lg-4 mb-4">

        <div class="card shadow-sm border-0 p-4">

            <h5 class="mb-3">Add New Product</h5>

            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                <div class="mb-2">
                    <input type="text"
                        name="product_name"
                        class="form-control"
                        placeholder="Product Name"
                        required>
                </div>

                <div class="mb-2">
                    <input type="text"
                        name="category"
                        class="form-control"
                        placeholder="Category"
                        required>
                </div>

                <div class="mb-2">
                    <input type="number"
                        name="stock"
                        class="form-control"
                        placeholder="Stock"
                        required>
                </div>

                <div class="mb-2">
                    <input type="number"
                        name="minimum_stock"
                        class="form-control"
                        placeholder="Minimum Stock"
                        value="10"
                        required>
                </div>

                <div class="mb-3">
                    <input type="number"
                        step="0.01"
                        name="price"
                        class="form-control"
                        placeholder="Price"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Add Product
                </button>

            </form>

        </div>

    </div>

    <!-- Inventory Table -->
    <div class="col-lg-8">

        <div class="card shadow-sm border-0 p-3">

            <h5 class="mb-3">Inventory Records</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Minimum</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse($products as $product)

                    <tr>

                        <td>{{ $product->id }}</td>

                        <td>
                            <strong>{{ $product->product_name }}</strong>
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $product->category }}
                            </span>
                        </td>

                        <td>{{ $product->stock }}</td>

                        <td>{{ $product->minimum_stock }}</td>

                        <td>
                            ₱{{ number_format($product->price,2) }}
                        </td>

                        <td>

                            @if($product->stock <= $product->minimum_stock)

                            <span class="badge bg-danger">
                                Critical Low Stock
                            </span>

                            @else

                            <span class="badge bg-success">
                                Optimal Stock
                            </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">
                            No products found.
                        </td>

                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection