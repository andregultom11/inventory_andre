<!-- resources/views/reports/stock.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">laporan stock</a></li>
                <li class="breadcrumb-item active" aria-current="page"></li>
            </ol>
        </nav>
        <h1>laporan stock</h1>
        <hr>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>pilihan filter</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.stock') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="low_stock" class="form-label">Low Stock</label>
                                <select class="form-control" id="low_stock" name="low_stock">
                                    <option value="false" {{ request('low_stock') == 'false' ? 'selected' : '' }}>All Items</option>
                                    <option value="true" {{ request('low_stock') == 'true' ? 'selected' : '' }}>Low Stock Only</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-control" id="category_id" name="category_id">
                                    <option value="all">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>hasil laporan stok. ({{ $items->count() }} Barang)</h5>
                {{-- <div>
                    <a href="#" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </a>
                    <a href="{{ route('reports.stock', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>
                    <a href="{{ route('reports.stock', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </a>
                </div> --}}
            </div>
            <div class="card-body">
                @if($items->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Category Barang</th>
                                    <th>Jumlah Barang</th>
                                    <th>persediaan yang harus tetap tersedia berapa</th>
                                    
                                    <th>status persediaan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td class="{{ $item->quantity <= $item->min_stock ? 'text-danger fw-bold' : '' }}">
                                        {{ $item->quantity }}
                                    </td>
                                    <td>{{ $item->min_stock }}</td>
                                   
                                    <td>
                                        @if($item->quantity == 0)
                                            <span class="badge bg-danger">Barang Tidak tersedia</span>
                                        @elseif($item->quantity <= $item->min_stock)
                                            <span class="badge bg-warning">stock tinggal sedikit</span>
                                        @else
                                            <span class="badge bg-success">stock ada</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-x display-4 text-muted"></i>
                        <p class="mt-3">Tidak ada item yang sesuai dengan kriteria yang kamu cari</p>
                        <a href="{{ route('reports.stock') }}" class="btn btn-primary">Clear Filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filters change (optional)
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('low_stock').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('category_id').addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
@endpush