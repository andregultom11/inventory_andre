@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card shadow-lg rounded-4 border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square me-2"></i> Edit Barang: {{ $item->name }}
                </h4>
                <a href="{{ route('items.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('items.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama dan Kategori --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Barang *</label>
                                <input type="text"
                                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                                    id="name" name="name"
                                    value="{{ old('name', $item->name) }}" required
                                    placeholder="Masukkan nama barang...">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label fw-semibold">Kategori Barang *</label>
                                <select class="form-select form-select-lg @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi Barang</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                            id="description" name="description" rows="3"
                            placeholder="Tuliskan deskripsi singkat...">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Quantity & Minimal Stok --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label fw-semibold">Jumlah Stok *</label>
                                <input type="number"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    id="quantity" name="quantity"
                                    value="{{ old('quantity', $item->quantity) }}" min="0" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_stock" class="form-label fw-semibold">Minimal Stok</label>
                                <input type="number"
                                    class="form-control @error('min_stock') is-invalid @enderror"
                                    id="min_stock" name="min_stock"
                                    value="{{ old('min_stock', $item->min_stock) }}" min="0">
                                @error('min_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Jika stok di bawah ini, akan muncul peringatan.</small>
                            </div>
                        </div>
                    </div>

                    {{-- Supplier & Lokasi --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="supplier" class="form-label fw-semibold">Pemasok Barang</label>
                                <input type="text"
                                    class="form-control @error('supplier') is-invalid @enderror"
                                    id="supplier" name="supplier"
                                    value="{{ old('supplier', $item->supplier) }}"
                                    placeholder="Nama pemasok...">
                                @error('supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="location" class="form-label fw-semibold">Lokasi Barang</label>
                                <input type="text"
                                    class="form-control @error('location') is-invalid @enderror"
                                    id="location" name="location"
                                    value="{{ old('location', $item->location) }}"
                                    placeholder="Lokasi penyimpanan...">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>


                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="purchase_date" class="form-label fw-semibold">Tanggal Pembelian</label>
                                <input type="date"
                                    class="form-control @error('purchase_date') is-invalid @enderror"
                                    id="purchase_date" name="purchase_date"
                                    value="{{ old('purchase_date', $item->purchase_date) }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript untuk menangani form --}}
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Focus ke field pertama
    document.getElementById('name').focus();

    // Validasi form sebelum submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validasi required fields
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Harap isi semua field yang wajib diisi!');
        }
    });

    // Remove validation on input
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });
    });
});
</script>
@endsection
@endsection