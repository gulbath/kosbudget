@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Edit Pengeluaran</h3>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('expenses.update', $expense->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    @if(session('error'))
                        <div class="alert alert-danger shadow-sm border-0 mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dompet Sumber <span class="text-danger">*</span></label>
                            <select name="wallet_id" class="form-select @error('wallet_id') is-invalid @enderror" required>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ (old('wallet_id', $expense->wallet_id) == $wallet->id) ? 'selected' : '' }}>
                                        {{ $wallet->name }} (Saldo: {{ \App\Helpers\FormatHelper::rupiah((float) $wallet->current_balance) }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted"><i class="fas fa-info-circle"></i> Mengubah dompet/jumlah akan menyesuaikan saldo otomatis.</small>
                            @error('wallet_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    @if($category->type === 'expense' || $category->type === 'both')
                                    <option value="{{ $category->id }}" {{ (old('category_id', $expense->category_id) == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jumlah (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', (int)$expense->amount) }}" required min="1">
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror" value="{{ old('transaction_date', $expense->transaction_date->format('Y-m-d')) }}" required>
                            @error('transaction_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="cash" {{ old('payment_method', $expense->payment_method) == 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                                <option value="bank_transfer" {{ old('payment_method', $expense->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="e_wallet" {{ old('payment_method', $expense->payment_method) == 'e_wallet' ? 'selected' : '' }}>E-Wallet / QRIS</option>
                                <option value="other" {{ old('payment_method', $expense->payment_method) == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tag (Opsional)</label>
                            <input type="text" name="tag" class="form-control @error('tag') is-invalid @enderror" value="{{ old('tag', $expense->tag) }}" placeholder="Contoh: makan-siang, tagihan-listrik">
                            @error('tag') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan / Deskripsi (Opsional)</label>
                        <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="3">{{ old('note', $expense->note) }}</textarea>
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Lampiran Bukti (Opsional)</label>
                        @if($expense->attachment)
                            <div class="mb-2 p-3 bg-light rounded border d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-file-alt text-secondary me-2"></i> File lampiran saat ini
                                </div>
                                <a href="{{ Storage::url($expense->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat File</a>
                            </div>
                        @endif
                        <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text">Unggah file baru untuk mengganti yang lama. Format: JPG, PNG, PDF. Maksimal: 2MB.</div>
                        @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> Perbarui Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
