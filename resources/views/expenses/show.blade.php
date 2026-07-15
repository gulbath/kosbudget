@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Rincian Pengeluaran</h3>
            <div>
                <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-primary shadow-sm me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white py-3">
                <div class="text-center">
                    <h5 class="mb-1 opacity-75">Nominal Pengeluaran</h5>
                    <h1 class="display-5 fw-bold mb-0">- {{ \App\Helpers\FormatHelper::rupiah((float) $expense->amount) }}</h1>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <h6 class="text-muted fw-bold mb-1">Tanggal Transaksi</h6>
                        <p class="mb-0 fs-5">{{ $expense->transaction_date->format('d F Y') }}</p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-1">Metode Pembayaran</h6>
                        <p class="mb-0 fs-5 text-capitalize">{{ str_replace('_', ' ', $expense->payment_method) }}</p>
                    </div>
                </div>
                
                <hr class="opacity-25">
                
                <div class="row mb-4">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <h6 class="text-muted fw-bold mb-2">Kategori</h6>
                        <span class="badge fs-6 px-3 py-2" style="background-color: {{ $expense->category->color }};">
                            <i class="fas {{ $expense->category->icon }} me-2"></i> {{ $expense->category->name }}
                        </span>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-muted fw-bold mb-2">Dompet Sumber</h6>
                        <div class="d-flex align-items-center bg-light rounded p-2 d-inline-block">
                            <i class="fas fa-wallet fs-4 text-secondary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $expense->wallet->name }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="opacity-25">

                <div class="mb-4">
                    <h6 class="text-muted fw-bold mb-2">Catatan Detail</h6>
                    <div class="p-3 bg-light rounded">
                        {{ $expense->note ?? 'Tidak ada catatan yang diberikan.' }}
                    </div>
                </div>

                @if($expense->tag)
                <div class="mb-4">
                    <h6 class="text-muted fw-bold mb-2">Tag</h6>
                    <span class="badge bg-info text-dark fs-6">#{{ $expense->tag }}</span>
                </div>
                @endif
                
                @if($expense->attachment)
                <div>
                    <h6 class="text-muted fw-bold mb-2">Lampiran Bukti</h6>
                    <a href="{{ Storage::url($expense->attachment) }}" target="_blank" class="btn btn-outline-secondary">
                        <i class="fas fa-external-link-alt me-1"></i> Buka Lampiran
                    </a>
                </div>
                @endif
            </div>
            <div class="card-footer bg-white text-muted small text-center py-3">
                Dicatat pada: {{ $expense->created_at->format('d M Y H:i:s') }}
                @if($expense->updated_at->ne($expense->created_at))
                    <br>Terakhir diubah: {{ $expense->updated_at->format('d M Y H:i:s') }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
