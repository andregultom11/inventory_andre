@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Laporan</h1>
        <hr>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Laporan Stock</h5>
                <p class="card-text">Lihat semua item beserta level stok terkini</p>
                <a href="{{ route('reports.stock') }}" class="btn btn-primary">membuat laporan</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">laporan transaksi</h5>
                <p class="card-text">Lihat semua transaksi persediaan.</p>
                <a href="{{ route('reports.transactions') }}" class="btn btn-primary">membuat laporan</a>
            </div>
        </div>
    </div>
</div>
@endsection