@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Edit Wallet: {{ $wallet->name }}</h5>
                <a href="{{ route('wallets.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('wallets.update', $wallet->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold small">Nama Wallet <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $wallet->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="initial_balance" class="form-label fw-bold small">Saldo Awal <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control" id="initial_balance" name="initial_balance" value="{{ old('initial_balance', (float) $wallet->initial_balance) }}" min="0" step="0.01" required>
                        </div>
                        <div class="form-text text-warning"><i class="fas fa-info-circle"></i> Mengubah saldo awal akan turut menyesuaikan saldo saat ini.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label fw-bold small">Ikon (Opsional)</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $wallet->icon) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label fw-bold small">Warna (Opsional)</label>
                            <input type="color" class="form-control form-control-color w-100" id="color" name="color" value="{{ old('color', $wallet->color) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold small">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $wallet->description) }}</textarea>
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $wallet->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold small" for="is_active">Aktifkan Wallet ini</label>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('wallets.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Perbarui Wallet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
