@extends('layouts.admin')

@section('page-title', 'Categories')
@section('breadcrumb')
<li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="brand-font">All Categories ({{ $categories->total() }})</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-hw">
        <i class="fas fa-plus me-2"></i>Add Category
    </a>
</div>

{{-- Search --}}
<form method="GET" class="mb-4">
    <div class="input-group" style="max-width:400px">
        <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ $search }}">
        <button class="btn btn-hw" type="submit"><i class="fas fa-search"></i></button>
        @if($search)<a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>@endif
    </div>
</form>

<div class="card border-0 shadow-sm" style="border-radius:14px">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="ps-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $cat->category_name }}</td>
                    <td class="text-muted small">{{ Str::limit($cat->description, 50) ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $cat->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($cat->status) }}
                        </span>
                    </td>
                    <td>{{ $cat->products()->count() }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" style="display:inline"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $categories->withQueryString()->links() }}</div>

@endsection
