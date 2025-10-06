@extends('layouts.app')

@section('title', 'Manajemen User - Reset Password')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-people me-2"></i>
                        Daftar User - Reset Password
                    </h3>
                    <div class="card-tools">
                        <span class="badge bg-{{ Auth::user()->role == 'super_admin' ? 'danger' : 'primary' }}">
                            Login sebagai: {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Alert Success --}}
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    {{-- Info Hak Akses --}}
                    @if(Auth::user()->role === 'admin')
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Info:</strong> Anda login sebagai <strong>Admin ({{ Auth::user()->name }})</strong>. Hanya dapat mereset password sendiri.
                    </div>
                    @elseif(Auth::user()->role === 'super_admin')
                    <div class="alert alert-warning">
                        <i class="bi bi-shield-check me-2"></i>
                        <strong>Info:</strong> Anda login sebagai <strong>Super Admin ({{ Auth::user()->name }})</strong>. Dapat mereset password semua user.
                    </div>
                    @endif

                    {{-- Tabel Users --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 25%">Nama User</th>
                                    <th style="width: 25%">Email</th>
                                    <th style="width: 20%">Role</th>
                                    <th style="width: 25%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $user->name }}
                                        @if($user->id === Auth::id())
                                            <span class="badge bg-success ms-1">Anda</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->role == 'super_admin' ? 'danger' : ($user->role == 'admin' ? 'primary' : 'secondary') }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.user-management.reset-form', $user->id) }}" 
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-key me-1"></i> Reset Password
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="bi bi-people-slash me-2"></i> Tidak ada user yang dapat diakses
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i> 
                        @if(Auth::user()->role === 'admin')
                            <strong>{{ Auth::user()->name }}</strong> (Admin) hanya dapat mengelola password sendiri
                        @else
                            <strong>{{ Auth::user()->name }}</strong> (Super Admin) dapat mengelola semua password user
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection