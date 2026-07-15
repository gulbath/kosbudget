@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Tambah Tagihan</h3>
    <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('bills.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Tagihan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Netflix, Listrik Kos, dll" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tipe <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="bill" {{ old('type') == 'bill' ? 'selected' : '' }}>Tagihan Fisik (Listrik, Air)</option>
                        <option value="subscription" {{ old('type') == 'subscription' ? 'selected' : '' }}>Langganan Digital (Netflix, Spotify)</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kategori Pengeluaran <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Sumber Dana Default (Dompet)</label>
                    <select name="wallet_id" class="form-select">
                        <option value="">Pilih Dompet...</option>
                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}" {{ old('wallet_id') == $wallet->id ? 'selected' : '' }}>{{ $wallet->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Digunakan jika pembayaran otomatis atau default saat bayar.</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" min="1" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Siklus Pembayaran <span class="text-danger">*</span></label>
                    <select name="billing_cycle" class="form-select" required>
                        <option value="weekly" {{ old('billing_cycle') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ old('billing_cycle', 'monthly') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>Kuartal (3 Bulan)</option>
                        <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Jatuh Tempo Pertama <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Ingatkan H- <span class="text-danger">*</span></label>
                    <input type="number" name="reminder_days" class="form-control" value="{{ old('reminder_days', 7) }}" min="0" max="30" required>
                    <div class="form-text">Hari sebelum jatuh tempo. 0 berarti di hari H.</div>
                </div>

                <div class="col-md-12 mb-4">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" role="switch" name="auto_create_expense" value="1" id="autoCreate" {{ old('auto_create_expense', 1) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="autoCreate">Buat Pengeluaran (Expense) secara otomatis setiap tagihan dibayar</label>
                    </div>
                </div>

                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Tagihan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
