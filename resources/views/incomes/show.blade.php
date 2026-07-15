@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Pemasukan</h3>
            <div>
                <a href="{{ route('incomes.edit', $income->id) }}" class="btn btn-outline-primary shadow-sm me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('incomes.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-0">
                <div class="bg-success text-white p-4 text-center rounded-top">
                    <div class="mb-2 opacity-75">Nominal Pemasukan</div>
                    <h1 class="fw-bold mb-0">+ {{ \App\Helpers\FormatHelper::rupiah((float) $income->amount) }}</h1>
                </div>
                
                <div class="p-4">
                    <div class="row mb-4 text-center border-bottom pb-4">
                        <div class="col-4 border-end">
                            <div class="text-muted small mb-1">Kategori</div>
                            <div class="fw-bold d-flex align-items-center justify-content-center">
                                <i class="fas {{ $income->category->icon ?? 'fa-tag' }} me-2" style="color: {{ $income->category->color ?? '#000' }};"></i>
                                {{ $income->category->name }}
                            </div>
                        </div>
                        <div class="col-4 border-end">
                            <div class="text-muted small mb-1">Tanggal</div>
                            <div class="fw-bold">{{ $income->transaction_date->format('d M Y') }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small mb-1">Disimpan Ke</div>
                            <div class="fw-bold"><i class="fas fa-wallet text-secondary me-1"></i> {{ $income->wallet->name }}</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small fw-bold">Metode Pembayaran</label>
                            <p class="mb-0">{{ ucwords(str_replace('_', ' ', $income->payment_method)) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small fw-bold">Tag</label>
                            <p class="mb-0">
                                @if($income->tag)
                                    <span class="badge bg-secondary">{{ $income->tag }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small fw-bold">Catatan</label>
                            <p class="mb-0 bg-light p-3 rounded">{{ $income->note ?: 'Tidak ada catatan.' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small fw-bold d-block mb-2">Lampiran Bukti</label>
                            @if($income->attachment)
                                @if(Str::endsWith($income->attachment, ['.pdf']))
                                    <a href="{{ Storage::url($income->attachment) }}" target="_blank" class="btn btn-outline-info">
                                        <i class="fas fa-file-pdf me-1"></i> Buka Dokumen PDF
                                    </a>
                                @else
                                    <div class="border rounded p-2 d-inline-block bg-light text-center" style="max-width: 100%;">
                                        <img src="{{ Storage::url($income->attachment) }}" alt="Lampiran" class="img-fluid rounded" style="max-height: 400px;">
                                        <div class="mt-2">
                                            <a href="{{ Storage::url($income->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-external-link-alt me-1"></i> Buka Penuh
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <p class="text-muted fst-italic">Tidak ada lampiran disertakan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light text-muted small text-center py-3">
                Transaksi dicatat pada: {{ $income->created_at->format('d M Y, H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection
