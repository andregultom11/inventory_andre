@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary">
        <i class="bi bi-tags"></i> Categories Management
    </h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary shadow-sm rounded-pill px-3">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow-lg border-0 rounded-4">
    <div class="card-body">
        {{-- Alert Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th class="text-start">Name</th>
                        <th>Description</th>
                        <th>Items Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="text-start fw-semibold">
                            <i class="bi bi-folder text-warning"></i> {{ $category->name }}
                        </td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info text-dark px-3 py-2 shadow-sm">
                                {{ $category->items_count }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('categories.show', $category) }}" 
                                   class="btn btn-sm btn-outline-info rounded-circle shadow-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('categories.edit', $category) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-circle shadow-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" 
                                        onclick="return confirm('Are you sure?')" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-muted py-4">
                            <i class="bi bi-inbox fs-4"></i> No categories found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
