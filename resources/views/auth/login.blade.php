@extends('layouts.auth')

@section('content')
<div class="card auth-card">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Login ke Akun Anda</h4>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" class="form-control border-start-0" type="password" name="password" required autocomplete="current-password">
                </div>
            </div>

            <!-- Remember Me -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label class="form-check-label text-muted" for="remember_me">Ingat Saya</label>
                </div>
                
                @if (Route::has('password.request'))
                    <a class="text-success text-decoration-none small" href="{{ route('password.request') }}">Lupa Password?</a>
                @endif
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Login <i class="fas fa-arrow-right ms-1"></i>
                </button>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">Belum punya akun? <a href="{{ route('register') }}" class="text-success text-decoration-none fw-bold">Daftar Sekarang</a></p>
            </div>
        </form>
    </div>
</div>
@endsection
