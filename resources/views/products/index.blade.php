@extends('layouts.app')

@section('content')

<div class="container py-4">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary mb-1">

                <i class="bi bi-box-seam-fill"></i>

                Inventory Dashboard

            </h2>

            <p class="text-muted">

                Manage all your inventory in one place.

            </p>

        </div>

        <div>

            <button
                class="btn btn-success me-2"
                data-bs-toggle="modal"
                data-bs-target="#addProductModal">

                <i class="bi bi-plus-circle"></i>

                Add Product

            </button>

           </button>

<a
    href="{{ route('products.pdf') }}"
    class="btn btn-danger">

    <i class="bi bi-file-earmark-pdf-fill"></i>

    Export PDF

</a>

<a
    href="{{ route('products.csv') }}"
    class="btn btn-success ms-2">

    <i class="bi bi-file-earmark-excel-fill"></i>

    Export Excel

</a>

</div>

</div>

        </div>

    </div>

    {{-- Low Stock Alert --}}
    @if($lowStockCount>0)

    <div class="alert alert-warning shadow-sm rounded-4">

        <h5>

            ⚠ Low Stock Alert

        </h5>

        <ul class="mb-0">

            @foreach($lowStocks as $item)

                <li>

                    <strong>{{ $item->product_name }}</strong>

                    ({{ $item->stock }} remaining)

                </li>

            @endforeach

        </ul>

    </div>

    @endif

    {{-- Dashboard Cards --}}
    <div class="row g-4 mb-4">

        {{-- Total Products --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow text-white"
                 style="background:linear-gradient(135deg,#0d6efd,#4f46e5); border-radius:20px;">

                <div class="card-body d-flex justify-content-between align-items-center"
                     style="height:160px;">

                    <div>

                        <h6>Total Products</h6>

                        <h1>{{ $totalProducts }}</h1>

                    </div>

                    <i class="bi bi-box-seam-fill"
                       style="font-size:60px;opacity:.25;"></i>

                </div>

            </div>

        </div>

        {{-- Low Stock --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow text-white"
                 style="background:linear-gradient(135deg,#dc3545,#ff6b6b); border-radius:20px;">

                <div class="card-body d-flex justify-content-between align-items-center"
                     style="height:160px;">

                    <div>

                        <h6>Low Stock</h6>

                        <h1>{{ $lowStockCount }}</h1>

                    </div>

                    <i class="bi bi-exclamation-triangle-fill"
                       style="font-size:60px;opacity:.25;"></i>

                </div>

            </div>

        </div>

        {{-- Inventory Value --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow text-white"
                 style="background:linear-gradient(135deg,#198754,#20c997); border-radius:20px;">

                <div class="card-body d-flex justify-content-between align-items-center"
                     style="height:160px;">

                    <div>

                        <h6>Inventory Value</h6>

                        <h3>

                            ₱{{ number_format($products->sum(fn($p)=>$p->price*$p->stock),2) }}

                        </h3>

                    </div>

                    <i class="bi bi-cash-stack"
                       style="font-size:60px;opacity:.25;"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Search --}}
    <div class="card shadow border-0 rounded-4 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <i class="bi bi-search"></i>

                Search Products

            </h5>

        </div>

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('products.index') }}">

                <div class="row">

                    <div class="col-md-4">

                        <input
                            type="text"
                            class="form-control"
                            name="search"
                            placeholder="Search Product..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-3">

                        <select
                            class="form-select"
                            name="category">

                            <option value="">

                                All Categories

                            </option>

                            @foreach($categories as $category)

                            <option
                                value="{{ $category }}"
                                {{ request('category')==$category ? 'selected':'' }}>

                                {{ $category }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <select
                            class="form-select"
                            name="sort">

                            <option value="">

                                Sort Stock

                            </option>

                            <option value="asc">

                                Lowest Stock

                            </option>

                            <option value="desc">

                                Highest Stock

                            </option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button
                            class="btn btn-primary w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Product Table --}}
    <div class="card shadow rounded-4 mx-auto" style="max-width:1150px;">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                Product List

            </h5>

        </div>

        <div class="card-body p-0">

            <table class="table table-sm table-hover table-bordered align-middle mb-0">

                <thead class="table-primary">

                <tr>

                    <th>ID</th>

                    <th>Product</th>

                    <th>Category</th>

                    <th>Stock</th>

                    <th>Minimum</th>

                    <th>Price</th>

                    <th>Status</th>

                    <th width="260">

                        Actions

                    </th>

                </tr>

                <tbody>
                    @forelse($products as $product)

<tr>

    <td>{{ $product->id }}</td>

    <td>{{ $product->product_name }}</td>

    <td>
        <span class="badge bg-info text-dark">
            {{ $product->category }}
        </span>
    </td>

    <td>{{ $product->stock }}</td>

    <td>{{ $product->minimum_stock }}</td>

    <td>₱{{ number_format($product->price,2) }}</td>

    <td>

        @if($product->stock <= $product->minimum_stock)

            <span class="badge bg-danger">

                Low Stock

            </span>

        @else

            <span class="badge bg-success">

                Available

            </span>

        @endif

    </td>

    <td style="white-space: nowrap;">

        <a href="{{ route('products.edit',$product) }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-pencil-square"></i>
        </a>

        <form action="{{ route('products.stockin',$product) }}"
              method="POST"
              class="d-inline">

            @csrf

            <input type="hidden"
                   name="quantity"
                   value="1">

            <button class="btn btn-success btn-sm">
                <i class="bi bi-plus"></i>
            </button>

        </form>

        <form action="{{ route('products.stockout',$product) }}"
              method="POST"
              class="d-inline">

            @csrf

            <input type="hidden"
                   name="quantity"
                   value="1">

            <button class="btn btn-warning btn-sm">
                <i class="bi bi-dash"></i>
            </button>

        </form>

        <form action="{{ route('products.destroy',$product) }}"
              method="POST"
              class="d-inline">

            @csrf
            @method('DELETE')

            <button
                onclick="return confirm('Delete this product?')"
                class="btn btn-danger btn-sm">

                <i class="bi bi-trash"></i>

            </button>

        </form>

    </td>

</tr>

@empty

<tr>

    <td colspan="8" class="text-center py-4">

        <h5 class="text-muted">

            No products found.

        </h5>

    </td>

</tr>

@endforelse

</tbody>

</table>

<div class="p-3">

    {{ $products->links() }}

</div>

</div>

</div>

{{-- Recent Transactions --}}
<div class="card shadow rounded-4 mt-4">

    <div class="card-header bg-secondary text-white">

        <h5 class="mb-0">

            <i class="bi bi-clock-history"></i>

            Recent Transactions

        </h5>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-light">

            <tr>

                <th>Product</th>

                <th>Type</th>

                <th>Quantity</th>

                <th>Remarks</th>

                <th>Date</th>

            </tr>

            <tbody>
                @forelse($transactions as $transaction)

<tr>

    <td>{{ $transaction->product->product_name }}</td>

    <td>

        @if($transaction->type == 'IN')

            <span class="badge bg-success">

                <i class="bi bi-arrow-down-circle"></i>

                Stock In

            </span>

        @else

            <span class="badge bg-warning text-dark">

                <i class="bi bi-arrow-up-circle"></i>

                Stock Out

            </span>

        @endif

    </td>

    <td>

        {{ $transaction->quantity }}

    </td>

    <td>

        {{ $transaction->remarks }}

    </td>

    <td>

        {{ $transaction->created_at->format('M d, Y h:i A') }}

    </td>

</tr>

@empty

<tr>

    <td colspan="5" class="text-center py-4">

        <h5 class="text-muted">

            No transactions yet.

        </h5>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

{{-- Add Product Modal --}}
<div class="modal fade"
     id="addProductModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form
                action="{{ route('products.store') }}"
                method="POST">

                @csrf

                <div class="modal-header bg-success text-white">

                    <h5 class="modal-title">

                        <i class="bi bi-plus-circle"></i>

                        Add Product

                    </h5>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Product Name

                        </label>

                        <input
                            type="text"
                            name="product_name"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Category

                        </label>

                        <input
                            type="text"
                            name="category"
                            class="form-control"
                            required>

                    </div>

                    <div class="row">

                        <div class="col">

                            <label class="form-label">

                                Stock

                            </label>

                            <input
                                type="number"
                                name="stock"
                                class="form-control"
                                required>

                        </div>

                        <div class="col">

                            <label class="form-label">

                                Minimum Stock

                            </label>

                            <input
                                type="number"
                                name="minimum_stock"
                                class="form-control"
                                required>

                        </div>

                    </div>

                    <div class="mt-3">

                        <label class="form-label">

                            Price

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        class="btn btn-success">

                        <i class="bi bi-save"></i>

                        Save Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</div>

@endsection