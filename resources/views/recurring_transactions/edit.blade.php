@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Transaksi Berulang</h3>
    <a href="{{ route('recurring_transactions.show', $transaction->id) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('recurring_transactions.update', $transaction->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Transaksi <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $transaction->title) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tipe Transaksi <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Pengeluaran (Expense)</option>
                        <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Pemasukan (Income)</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Dompet (Wallet) <span class="text-danger">*</span></label>
                    <select name="wallet_id" class="form-select" required>
                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}" {{ old('wallet_id', $transaction->wallet_id) == $wallet->id ? 'selected' : '' }}>{{ $wallet->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount', (float)$transaction->amount) }}" min="1" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Frekuensi <span class="text-danger">*</span></label>
                    <select name="frequency" class="form-select" id="frequencySelect" required onchange="toggleCustom()">
                        <option value="daily" {{ old('frequency', $transaction->frequency) == 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ old('frequency', $transaction->frequency) == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ old('frequency', $transaction->frequency) == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="quarterly" {{ old('frequency', $transaction->frequency) == 'quarterly' ? 'selected' : '' }}>Kuartal (3 Bulan)</option>
                        <option value="yearly" {{ old('frequency', $transaction->frequency) == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                        <option value="custom" {{ old('frequency', $transaction->frequency) == 'custom' ? 'selected' : '' }}>Kustom</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3 {{ old('frequency', $transaction->frequency) === 'custom' ? '' : 'd-none' }}" id="customIntervalDiv">
                    <label class="form-label fw-bold">Interval (Hari) <span class="text-danger">*</span></label>
                    <input type="number" name="interval_value" id="intervalValue" class="form-control" value="{{ old('interval_value', $transaction->interval_value) }}" min="1">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $transaction->start_date ? \Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d') : '') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal Berakhir (Opsional)</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Batas Maksimal Eksekusi (Opsional)</label>
                    <input type="number" name="max_occurrences" class="form-control" value="{{ old('max_occurrences', $transaction->max_occurrences) }}" min="1">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $transaction->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="paused" {{ old('status', $transaction->status) == 'paused' ? 'selected' : '' }}>Dihentikan Sementara (Paused)</option>
                        <option value="cancelled" {{ old('status', $transaction->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                    <textarea name="note" class="form-control" rows="2">{{ old('note', $transaction->note) }}</textarea>
                </div>

                <div class="col-md-12 mb-4">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" role="switch" name="auto_execute" value="1" id="autoExecute" {{ old('auto_execute', $transaction->auto_execute) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="autoExecute">Eksekusi Secara Otomatis oleh Sistem (Sangat Disarankan)</label>
                    </div>
                </div>

                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Perbarui Transaksi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleCustom() {
        var freq = document.getElementById('frequencySelect').value;
        var customDiv = document.getElementById('customIntervalDiv');
        if(freq === 'custom') {
            customDiv.classList.remove('d-none');
            document.getElementById('intervalValue').required = true;
        } else {
            customDiv.classList.add('d-none');
            document.getElementById('intervalValue').required = false;
        }
    }
</script>
@endpush
