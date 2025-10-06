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
                <li class="breadcrumb-item active fw-bold" aria-current="page">Edit {{ $category->name }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h1 class="fw-bold text-primary">
                <i class="bi bi-pencil-square"></i> Edit Category
            </h1>
            <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>
        <hr>
    </div>
</div>

<div class="row">
    {{-- Edit Form --}}
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <form action="{{ route('categories.update', $category) }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Category Name *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" 
                                value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                            id="description" name="description" rows="3" 
                            placeholder="Write a short description...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm px-4">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary shadow px-4">
                            <i class="bi bi-save"></i> Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Info Panel --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-primary text-white fw-bold rounded-top-4">
                <i class="bi bi-info-circle"></i> Category Information
            </div>
            <div class="card-body">
                <p><i class="bi bi-box-seam"></i> <strong>Total Items:</strong> 
                    <span class="badge bg-info text-dark">{{ $category->items_count }}</span>
                </p>
                <p><i class="bi bi-calendar-plus"></i> <strong>Created:</strong> {{ $category->created_at->format('M d, Y') }}</p>
                <p><i class="bi bi-calendar-check"></i> <strong>Last Updated:</strong> {{ $category->updated_at->format('M d, Y') }}</p>
                
                @if($category->items_count > 0)
                    <div class="alert alert-warning mt-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <span>This category contains {{ $category->items_count }} items and cannot be deleted.</span>
                    </div>
                @else
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 shadow-sm"
                            onclick="return confirm('Are you sure you want to delete this category?')">
                            <i class="bi bi-trash"></i> Delete Category
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
