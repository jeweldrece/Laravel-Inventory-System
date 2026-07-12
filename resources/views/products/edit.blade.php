@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Edit Product</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('products.update', $product) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input
                        type="text"
                        name="product_name"
                        class="form-control"
                        value="{{ old('product_name', $product->product_name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input
                        type="text"
                        name="category"
                        class="form-control"
                        value="{{ old('category', $product->category) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input
                        type="number"
                        name="stock"
                        class="form-control"
                        value="{{ old('stock', $product->stock) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Minimum Stock</label>
                    <input
                        type="number"
                        name="minimum_stock"
                        class="form-control"
                        value="{{ old('minimum_stock', $product->minimum_stock) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        class="form-control"
                        value="{{ old('price', $product->price) }}"
                        required>
                </div>

                <button class="btn btn-success">
                    Update Product
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

@endsection