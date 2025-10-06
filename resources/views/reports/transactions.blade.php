<!-- resources/views/reports/transactions.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transaction Report</li>
            </ol>
        </nav>
        <h1>Transaction Report</h1>
        <hr>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Filter Options</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.transactions') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                    value="{{ request('start_date') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                    value="{{ request('end_date') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="type" class="form-label">Transaction Type</label>
                                <select class="form-control" id="type" name="type">
                                    <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All Types</option>
                                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stock In</option>
                                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                                    <a href="{{ route('reports.transactions') }}" class="btn btn-secondary">Reset</a>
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
                <h5>Transaction History ({{ $transactions->total() }} records)</h5>
                {{-- <div>
                    <a href="#" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </a>
                    <a href="{{ route('reports.transactions', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>
                </div> --}}
            </div>
            <div class="card-body">
                @if($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal dan Waktu</th>
                                    <th>Barang</th>
                                    <th>Kategori Barang</th>
                                    <th>Type</th>
                                    <th>perubahan jumlah</th>
                                    <th>pengguna</th>
                                    <th>catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                    <!-- PERBAIKAN: Tambahkan null coalescing operator -->
                                    <td>{{ $transaction->item->name ?? 'Item Sudah Dihapus' }}</td>
                                    <td>{{ $transaction->item->category->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $transaction->type == 'in' ? 'success' : ($transaction->type == 'out' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($transaction->type) }}
                                        </span>
                                    </td>
                                    <td class="{{ $transaction->type == 'in' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type == 'in' ? '+' : '' }}{{ $transaction->quantity_change }}
                                    </td>
                                    <!-- PERBAIKAN: Tambahkan null coalescing operator -->
                                    <td>{{ $transaction->user->name ?? 'System' }}</td>
                                    <td>{{ $transaction->notes ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $transactions->withQueryString()->links() }}
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>jumlah total stok yang masuk</h6>
                                    <h4 class="text-success">+{{ $transactions->where('type', 'in')->sum('quantity_change') }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>jumlah total stok yang keluar</h6>
                                    <h4 class="text-danger">{{ $transactions->where('type', 'out')->sum('quantity_change') }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>perubahan bersih</h6>
                                    <h4 class="{{ $netChange >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $netChange >= 0 ? '+' : '' }}{{ $netChange }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-x display-4 text-muted"></i>
                        <p class="mt-3">Tidak ada transaksi yang sesuai dengan kriteria pencarian/penyaringan kamu.</p>
                        <a href="{{ route('reports.transactions') }}" class="btn btn-primary">Clear Filters</a>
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
        // Set default dates if not set
        if (!document.getElementById('start_date').value) {
            const oneMonthAgo = new Date();
            oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);
            document.getElementById('start_date').value = oneMonthAgo.toISOString().split('T')[0];
        }
        
        if (!document.getElementById('end_date').value) {
            const today = new Date();
            document.getElementById('end_date').value = today.toISOString().split('T')[0];
        }
        
        // Auto-submit form when filters change (optional)
        document.getElementById('type').addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
@endpush