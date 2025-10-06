<!-- resources/views/categories/create.blade.php -->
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
                <li class="breadcrumb-item active fw-bold" aria-current="page">Add New Category</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h1 class="fw-bold text-success">
                <i class="bi bi-plus-circle"></i> Add New Category
            </h1>
            <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>
        <hr>
    </div>
</div>

<div class="row">
    {{-- Create Form --}}
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Category Name *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" 
                                value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                            id="description" name="description" rows="3" 
                            placeholder="Write a short description...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm px-4">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success shadow px-4">
                            <i class="bi bi-save"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Quick Guide Panel --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-success text-white fw-bold rounded-top-4">
                <i class="bi bi-lightbulb"></i> Quick Guide
            </div>
            <div class="card-body">
                <p><i class="bi bi-asterisk text-danger"></i> <strong>Fields marked with * are required.</strong></p>
                <p><i class="bi bi-check2-circle text-primary"></i> <strong>Category Name:</strong> Must be unique and descriptive.</p>
                <p><i class="bi bi-journal-text text-secondary"></i> <strong>Description:</strong> Optional details about the category.</p>
                <div class="alert alert-warning d-flex align-items-center mt-3 gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>Categories cannot be deleted if they have associated items.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
