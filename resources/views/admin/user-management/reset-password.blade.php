@extends('layouts.app')

@section('title', 'Reset Password - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-key me-2"></i>
                        Reset Password User
                    </h3>
                    <div class="card-tools">
                        <span class="badge bg-{{ Auth::user()->role == 'super_admin' ? 'danger' : 'primary' }}">
                            Login sebagai: {{ Auth::user()->name }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.user-management.reset-password', $user->id) }}">
                    @csrf
                    
                    <div class="card-body">
                        {{-- Informasi User yang Login --}}
                        <div class="alert alert-primary">
                            <h5 class="alert-heading">
                                <i class="bi bi-person-check me-2"></i>Anda Login Sebagai
                            </h5>
                            <hr>
                            <p class="mb-1"><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                            <p class="mb-0"><strong>Role:</strong> 
                                <span class="badge bg-{{ Auth::user()->role == 'super_admin' ? 'danger' : 'primary' }}">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </p>
                        </div>

                        {{-- Informasi User yang Akan Direset --}}
                        <div class="alert alert-info">
                            <h5 class="alert-heading">
                                <i class="bi bi-person me-2"></i>User yang Akan Direset Password
                            </h5>
                            <hr>
                            <p class="mb-1"><strong>Nama:</strong> {{ $user->name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                            <p class="mb-0"><strong>Role:</strong> 
                                <span class="badge bg-{{ $user->role == 'super_admin' ? 'danger' : ($user->role == 'admin' ? 'primary' : 'secondary') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </p>
                            
                            {{-- Info Hak Akses --}}
                            @if(Auth::user()->role === 'admin' && $user->id !== Auth::id())
                            <hr>
                            <div class="alert alert-warning mt-2 mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Peringatan:</strong> Admin hanya dapat mereset password sendiri.
                            </div>
                            @endif
                        </div>

                        {{-- Input Password Baru --}}
                        <div class="mb-3">
                            <label for="new_password" class="form-label">
                                <i class="bi bi-lock me-1"></i>Password Baru untuk {{ $user->name }}
                            </label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                   id="new_password" name="new_password" 
                                   placeholder="Masukkan password baru (minimal 6 karakter)" required>
                            @error('new_password')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        {{-- Konfirmasi Password Baru --}}
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">
                                <i class="bi bi-lock me-1"></i>Konfirmasi Password Baru
                            </label>
                            <input type="password" class="form-control" 
                                   id="new_password_confirmation" name="new_password_confirmation" 
                                   placeholder="Konfirmasi password baru" required>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Reset Password {{ $user->name }}
                        </button>
                        <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar User
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection