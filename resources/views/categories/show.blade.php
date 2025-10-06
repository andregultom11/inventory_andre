@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light p-2 rounded-3 shadow-sm">
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Categories</a>
                </li>
                <li class="breadcrumb-item active fw-bold" aria-current="page">{{ $category->name }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h1 class="fw-bold text-primary">
                <i class="bi bi-folder2-open"></i> {{ $category->name }}
            </h1>
            <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali Ke Categories
            </a>
        </div>
        <hr>
    </div>
</div>

<div class="row">
    {{-- Category Details --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-primary text-white fw-bold rounded-top-4">
                <i class="bi bi-info-circle"></i> Category Details
            </div>
            <div class="card-body">
                <table class="table table-borderless align-middle">
                    <tr>
                        <th width="40%"><i class="bi bi-tag"></i> Name</th>
                        <td class="fw-semibold">{{ $category->name }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-text-paragraph"></i> Description</th>
                        <td>{{ $category->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-box-seam"></i> Total Items</th>
                        <td><span class="badge bg-info text-dark px-3 py-2">{{ $items->total() }}</span></td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-calendar-plus"></i> Created</th>
                        <td>{{ $category->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-calendar-check"></i> Updated</th>
                        <td>{{ $category->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary shadow-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    @if($category->items_count == 0)
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger shadow-sm"
                                onclick="return confirm('Are you sure you want to delete this category?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Items List --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center rounded-top-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-boxes"></i> Items in this Category ({{ $items->total() }})
                </h5>
                <a href="{{ route('items.create') }}?category_id={{ $category->id }}" class="btn btn-sm btn-primary shadow-sm">
                    <i class="bi bi-plus-circle"></i> Add Item
                </a>
            </div>
            <div class="card-body">
                @if($items->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th class="text-start">Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td class="text-start fw-semibold">{{ $item->name }}</td>
                                    <td>
                                        <span class="{{ $item->quantity <= $item->min_stock ? 'text-danger fw-bold' : '' }}">
                                            {{ $item->quantity }}
                                            @if($item->quantity <= $item->min_stock)
                                                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                            @endif
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->status ? 'success' : 'secondary' }}">
                                            {{ $item->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('items.show', $item) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle shadow-sm" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('items.edit', $item) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle shadow-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $items->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="mt-3">No items found in this category.</p>
                        <a href="{{ route('items.create') }}?category_id={{ $category->id }}" class="btn btn-primary shadow-sm">
                            <i class="bi bi-plus-circle"></i> Add First Item
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
