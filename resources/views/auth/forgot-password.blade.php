@extends('layouts.auth')

@section('content')
<div class="card auth-card">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-3">Lupa Password?</h4>
        <p class="text-muted small mb-4">Tidak masalah. Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset password Anda.</p>
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Kirim Tautan Reset <i class="fas fa-paper-plane ms-1"></i>
                </button>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-secondary text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
