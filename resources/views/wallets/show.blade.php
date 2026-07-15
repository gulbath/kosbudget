@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Wallet</h3>
            <div>
                <a href="{{ route('wallets.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-auto text-center mb-3 mb-md-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white mx-auto" style="width: 80px; height: 80px; background-color: {{ $wallet->color ?? '#22C55E' }};">
                            <i class="fas {{ $wallet->icon ?? 'fa-wallet' }} fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-md">
                        <h4 class="fw-bold mb-1">{{ $wallet->name }}</h4>
                        <p class="text-muted mb-2">{{ $wallet->description ?? 'Tidak ada deskripsi' }}</p>
                        @if($wallet->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </div>
                    <div class="col-md-auto text-md-end mt-4 mt-md-0">
                        <p class="text-muted small mb-1">Saldo Saat Ini</p>
                        <h2 class="fw-bold text-success mb-0">{{ \App\Helpers\FormatHelper::rupiah((float) $wallet->current_balance) }}</h2>
                        <p class="text-muted small mt-2 mb-0">Saldo Awal: {{ \App\Helpers\FormatHelper::rupiah((float) $wallet->initial_balance) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Placeholder untuk Transaksi -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-history me-2 text-muted"></i> Histori Transaksi</h6>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-receipt fa-3x text-muted opacity-25 mb-3"></i>
                <h6 class="fw-bold text-muted">Belum Ada Transaksi</h6>
                <p class="text-muted small">Fitur Pemasukan dan Pengeluaran akan ditambahkan pada tahap selanjutnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection
