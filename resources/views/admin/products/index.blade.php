@extends('layouts.admin')

@section('page-title', 'Products')
@section('breadcrumb')
<li class="breadcrumb-item active">Products</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="brand-font">All Products ({{ $products->total() }})</h4>
    <a href="{{ route('admin.products.create') }}" class="btn btn-hw">
        <i class="fas fa-plus me-2"></i>Add Product
    </a>
</div>

{{-- Search & Filter --}}
<form method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search by name or model code..." value="{{ $search }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-hw w-100"><i class="fas fa-search me-1"></i>Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm" style="border-radius:14px">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="" style="width:45px;height:45px;object-fit:cover;border-radius:8px">
                        @else
                            <div style="width:45px;height:45px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.2rem">🏎️</div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $product->product_name }}</div>
                        <div class="text-muted small">{{ $product->model_code }}</div>
                    </td>
                    <td>{{ $product->category->category_name ?? '—' }}</td>
                    <td class="fw-bold text-danger">₹{{ number_format($product->price, 2) }}</td>
                    <td>
                        @if($product->stock <= 5)
                            <span class="badge bg-danger">{{ $product->stock }}</span>
                        @else
                            <span class="badge bg-success">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td>
                        @if($product->is_featured)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-muted"></i>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline"
                              onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $products->withQueryString()->links() }}</div>

@endsection
