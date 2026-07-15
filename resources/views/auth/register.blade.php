@extends('layouts.auth')

@section('content')
<div class="card auth-card">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Buat Akun Baru</h4>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input id="name" class="form-control border-start-0" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" class="form-control border-start-0" type="password" name="password" required autocomplete="new-password">
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password_confirmation" class="form-control border-start-0" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Daftar Akun <i class="fas fa-user-plus ms-1"></i>
                </button>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}" class="text-success text-decoration-none fw-bold">Login di sini</a></p>
            </div>
        </form>
    </div>
</div>
@endsection
