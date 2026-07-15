@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Catat Pemasukan Baru</h5>
                <a href="{{ route('incomes.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('incomes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="amount" class="form-label fw-bold small">Nominal Pemasukan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" class="form-control form-control-lg text-success fw-bold" id="amount" name="amount" value="{{ old('amount') }}" min="1" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="transaction_date" class="form-label fw-bold small">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-lg" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="wallet_id" class="form-label fw-bold small">Simpan ke Wallet <span class="text-danger">*</span></label>
                            <select class="form-select" id="wallet_id" name="wallet_id" required>
                                <option value="" disabled selected>Pilih Wallet...</option>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ old('wallet_id') == $wallet->id ? 'selected' : '' }}>
                                        {{ $wallet->name }} (Saldo: {{ \App\Helpers\FormatHelper::rupiah((float) $wallet->current_balance) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold small">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="" disabled selected>Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="payment_method" class="form-label fw-bold small">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash / Tunai</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                                <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tag" class="form-label fw-bold small">Tag (Opsional)</label>
                            <input type="text" class="form-control" id="tag" name="tag" value="{{ old('tag') }}" placeholder="Contoh: proyek-a, klien-budi">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label fw-bold small">Lampiran Bukti (Opsional)</label>
                        <input class="form-control" type="file" id="attachment" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text">Maksimal 2MB. Format: JPG, PNG, PDF.</div>
                    </div>

                    <div class="mb-4">
                        <label for="note" class="form-label fw-bold small">Catatan (Opsional)</label>
                        <textarea class="form-control" id="note" name="note" rows="3" placeholder="Tambahkan rincian pemasukan ini...">{{ old('note') }}</textarea>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('incomes.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Pemasukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
