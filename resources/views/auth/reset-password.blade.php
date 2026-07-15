@extends('layouts.auth')

@section('content')
<div class="card auth-card">
    <div class="card-body p-4 p-md-5">
        <h4 class="fw-bold mb-4">Reset Password</h4>
        
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input id="email" class="form-control border-start-0" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password" class="form-control border-start-0" type="password" name="password" required>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input id="password_confirmation" class="form-control border-start-0" type="password" name="password_confirmation" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Reset Password <i class="fas fa-check ms-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
