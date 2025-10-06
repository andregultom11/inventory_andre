@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('items.index') }}" class="text-decoration-none"><i class="bi bi-boxes me-1"></i>Items</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $item->name }}</li>
                    </ol>
                    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Item Information -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Item Information</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover">
                            <tbody>
                                <tr>
                                    <th width="30%" class="ps-4"><i class="bi bi-tag me-2 text-primary"></i>Name</th>
                                    <td>{{ $item->name }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-grid me-2 text-primary"></i>Category</th>
                                    <td>
                                        @if($item->category)
                                            <span class="badge bg-info bg-opacity-10 text-info">{{ $item->category->name }}</span>
                                        @else
                                            <span class="text-muted">No Category</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-text-paragraph me-2 text-primary"></i>Description</th>
                                    <td>{{ $item->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-box me-2 text-primary"></i>Persediaan barang</th>
                                    <td>
                                        <span class="badge {{ $item->quantity <= $item->min_stock ? 'bg-danger' : 'bg-success' }} rounded-pill px-3 py-2">
                                            {{ $item->quantity }}
                                            @if($item->quantity <= $item->min_stock)
                                                <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                                            @endif
                                        </span>
                                        @if($item->quantity <= $item->min_stock)
                                            <span class="text-danger ms-2 fw-semibold">Low Stock Warning!</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-exclamation-triangle me-2 text-primary"></i>Minimum Stock</th>
                                    <td>{{ $item->min_stock }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-truck me-2 text-primary"></i>Supplier</th>
                                    <td>{{ $item->supplier ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-geo-alt me-2 text-primary"></i>Location</th>
                                    <td>{{ $item->location ?? '-' }}</td>
                                </tr>
                                {{-- <tr>
                                    <th class="ps-4"><i class="bi bi-circle-fill me-2 text-primary"></i>Status</th>
                                    <td>
                                        <span class="badge bg-{{ $item->status ? 'success' : 'secondary' }} rounded-pill px-3 py-2">
                                            {{ $item->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr> --}}
                                <tr>
                                    <th class="ps-4"><i class="bi bi-calendar-plus me-2 text-primary"></i>Created</th>
                                    <td>{{ $item->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-4"><i class="bi bi-calendar-check me-2 text-primary"></i>Last Updated</th>
                                    <td>{{ $item->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Stock Adjustment & History -->
        <div class="col-lg-6">
            <!-- Stock Adjustment Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-clipboard-plus me-2"></i>Stock Adjustment</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('items.adjust-stock', $item) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="adjustment" class="form-label fw-semibold">Adjustment Amount *</label>
                                    <input type="number" class="form-control border-primary border-1" id="adjustment" name="adjustment" required>
                                    <small class="form-text text-muted">
                                        <i class="bi bi-plus-circle text-success me-1"></i> Positive = Add Stock
                                        <br>
                                        <i class="bi bi-dash-circle text-danger me-1"></i> Negative = Reduce Stock
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label fw-semibold">Notes *</label>
                                    <textarea class="form-control border-primary border-1" id="notes" name="notes" rows="2" placeholder="Reason for adjustment..."></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning fw-semibold py-2 px-4">
                            <i class="bi bi-clipboard-check me-2"></i> Adjust Stock
                        </button>
                    </form>
                </div>
            </div>

            <!-- Transaction History Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Transaction History</h5>
                </div>
                <div class="card-body">
                    @if($item->transactions && $item->transactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Quantity</th>
                                        <th>User</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item->transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $transaction->type == 'in' ? 'success' : 'danger' }} rounded-pill">
                                                {{ $transaction->type }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold {{ $transaction->type == 'in' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->type == 'in' ? '+' : '-' }}{{ $transaction->quantity_change }}
                                        </td>
                                        <td>{{ $transaction->user->name ?? 'System' }}</td>
                                        <td>
                                            <span class="d-inline-block text-truncate" style="max-width: 150px;" title="{{ $transaction->notes ?? '' }}">
                                                {{ $transaction->notes ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <p class="text-muted mt-3">No transaction history found for this item.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 0.75rem;
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    .table-borderless tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table-borderless tbody tr:last-child {
        border-bottom: none;
    }
    
    .table-borderless tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endsection