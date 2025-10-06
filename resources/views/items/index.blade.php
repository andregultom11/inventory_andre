<!-- resources/views/items/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary">📦 Items Management</h1>
    <div class="d-flex gap-2">
        <!-- Search Form -->
        <form action="{{ route('items.index') }}" method="GET" class="d-flex shadow-sm rounded" id="searchForm">
            <input type="text" name="search" id="searchInput" 
                class="form-control me-2 border-0" 
                placeholder="🔍 Cari barang..." 
                value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">Search</button>
        </form>

       <a href="{{ route('items.create') }}" class="btn btn-red shadow-sm">
    <i class="bi bi-plus-circle"></i> Tambah Barang
</a>

<style>
.btn-red {
    background-color: #ff0000; /* merah terang */
    color: #fff;
    border: none;
}

.btn-red:hover {
    background-color: #e60000; /* sedikit lebih gelap saat hover */
    color: #fff;
}
</style>

    </div>
</div>

{{-- 🔔 Flash Messages --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-lg border-0 rounded-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah Barang</th>
                        <th>Stok Minimum</th>
                        {{-- <th>Status</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @forelse($items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->category->name }}</span></td>
                        <td class="text-center">
                            <span class="{{ $item->quantity <= $item->min_stock ? 'text-danger fw-bold' : 'text-success fw-semibold' }}">
                                {{ $item->quantity }}
                                @if($item->quantity <= $item->min_stock)
                                    <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                @endif
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">
                                {{ $item->min_stock }}
                            </span>
                        </td>
                        {{-- <td class="text-center">
                            <span class="badge px-3 py-2 bg-{{ $item->status ? 'success' : 'secondary' }}">
                                {{ $item->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td> --}}
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada barang ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $items->appends(request()->query())->links() }}
        </div>
    </div>
</div>

{{-- Script untuk reset otomatis ketika input search dikosongkan --}}
<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        if (this.value === '') {
            window.location = "{{ route('items.index') }}";
        }
    });
</script>
@endsection