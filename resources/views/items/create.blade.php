<!-- resources/views/items/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="fw-bold text-primary"><i class="bi bi-plus-circle"></i> Tambahkan Barang Baru</h1>
        <p class="text-muted">Isi form di bawah untuk menambahkan item baru ke dalam sistem inventaris.</p>
        <hr>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <form action="{{ route('items.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Barang *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-box"></i></span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-semibold">Kategori Barang *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id" name="category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                            id="description" name="description" rows="3" placeholder="Tuliskan deskripsi barang...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label fw-semibold">Jumlah Barang *</label>
                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                id="quantity" name="quantity" value="{{ old('quantity', 0) }}" min="0" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="min_stock" class="form-label fw-semibold">Stok Minimum *</label>
                            <input type="number" class="form-control @error('min_stock') is-invalid @enderror" 
                                id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}" min="0">
                            @error('min_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="supplier" class="form-label fw-semibold">Pemasok Barang *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-truck"></i></span>
                                <input type="text" class="form-control @error('supplier') is-invalid @enderror" 
                                    id="supplier" name="supplier" value="{{ old('supplier') }}">
                            </div>
                            @error('supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label fw-semibold">Lokasi Barang *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                    id="location" name="location" value="{{ old('location') }}">
                            </div>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="purchase_date" class="form-label fw-semibold">Tanggal Pembelian *</label>
                        <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                            id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}">
                        @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('items.index') }}" class="btn btn-light border shadow-sm">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary shadow px-4">
                            <i class="bi bi-save"></i> Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-info-circle"></i> Quick Guide
            </div>
            <div class="card-body">
                <p>📌 Kolom bertanda * wajib diisi.</p>
                <p>💡 <strong>Stok minimum</strong> digunakan sebagai batas peringatan stok rendah agar operasional tetap lancar.</p>
                <p>🚀 Gunakan informasi yang akurat agar sistem inventaris bekerja optimal.</p>
            </div>
        </div>
    </div>
</div>
@endsection