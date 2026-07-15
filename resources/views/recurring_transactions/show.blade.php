@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Transaksi Berulang</h3>
    <div>
        <a href="{{ route('recurring_transactions.edit', $transaction->id) }}" class="btn btn-primary shadow-sm me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('recurring_transactions.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger shadow-sm border-0 mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Ringkasan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle bg-light d-flex justify-content-center align-items-center me-3 {{ $transaction->type === 'income' ? 'text-success' : 'text-danger' }}" style="width: 50px; height: 50px; font-size: 1.5rem;">
                        <i class="fas {{ $transaction->type === 'income' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $transaction->title }}</h5>
                        <span class="badge {{ $transaction->status === 'active' ? 'bg-success' : ($transaction->status === 'paused' ? 'bg-warning' : 'bg-secondary') }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-4 text-center">
                    <p class="text-muted small mb-1">Nominal</p>
                    <h2 class="fw-bold {{ $transaction->type === 'income' ? 'text-success' : 'text-danger' }} mb-0">
                        {{ \App\Helpers\FormatHelper::rupiah((float)$transaction->amount) }}
                    </h2>
                    <p class="text-muted small">/ {{ ucfirst($transaction->frequency) }} {{ $transaction->frequency === 'custom' ? '('.$transaction->interval_value.' hari)' : '' }}</p>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="far fa-calendar-alt me-2"></i> Eksekusi Berikutnya:</span>
                    <span class="fw-bold">{{ $transaction->next_run_at ? \Carbon\Carbon::parse($transaction->next_run_at)->format('d M Y') : '-' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-history me-2"></i> Eksekusi Terakhir:</span>
                    <span class="fw-bold">{{ $transaction->last_run_at ? \Carbon\Carbon::parse($transaction->last_run_at)->format('d M Y') : 'Belum Pernah' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-sync-alt me-2"></i> Total Dieksekusi:</span>
                    <span class="fw-bold">{{ $transaction->executed_count }} kali</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-wallet me-2"></i> Dompet:</span>
                    <span class="fw-bold">{{ $transaction->wallet->name }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-tag me-2"></i> Kategori:</span>
                    <span class="fw-bold">{{ $transaction->category->name }}</span>
                </div>
            </div>
        </div>

        @if($transaction->status === 'active')
        <!-- Action Buttons -->
        <div class="card shadow-sm border-0 border-top border-primary border-3 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-bolt me-2 text-primary"></i> Eksekusi Manual</h6>
                <form action="{{ route('recurring_transactions.execute', $transaction->id) }}" method="POST" id="formExecuteNow">
                    @csrf
                    <button type="button" class="btn btn-primary w-100 fw-bold mb-3" onclick="confirmExecute()">
                        <i class="fas fa-play me-1"></i> Run Now
                    </button>
                    <small class="text-muted d-block text-center">Peringatan: ini akan langsung membuat catatan pengeluaran/pemasukan dan memotong/menambah dompet saat ini juga.</small>
                </form>
            </div>
        </div>
        
        <form action="{{ route('recurring_transactions.pause', $transaction->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-warning w-100 fw-bold">
                <i class="fas fa-pause me-1"></i> Pause (Hentikan Sementara)
            </button>
        </form>
        @elseif($transaction->status === 'paused')
        <form action="{{ route('recurring_transactions.resume', $transaction->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success w-100 fw-bold">
                <i class="fas fa-play me-1"></i> Resume (Lanjutkan)
            </button>
        </form>
        @endif
    </div>

    <div class="col-lg-8">
        <!-- Jadwal Preview -->
        @if(count($previews) > 0)
        <div class="card shadow-sm border-0 mb-4 bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-calendar-day me-2 text-primary"></i> Preview Jadwal Eksekusi Berikutnya</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($previews as $preview)
                        <span class="badge bg-primary px-3 py-2 fs-6"><i class="far fa-calendar me-1"></i> {{ $preview->format('d M Y') }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Riwayat Eksekusi -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Riwayat Eksekusi (Logs)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu Eksekusi</th>
                                <th>Status</th>
                                <th>Pesan</th>
                                <th>Ref ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaction->logs as $log)
                            <tr>
                                <td>{{ $log->executed_at->format('d M Y, H:i') }}</td>
                                <td>
                                    @if($log->status === 'success')
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Sukses</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i> Gagal</span>
                                    @endif
                                </td>
                                <td>{{ $log->message }}</td>
                                <td>{{ $log->reference_id ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat eksekusi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmExecute() {
        Swal.fire({
            title: 'Eksekusi Manual?',
            text: "Apakah Anda yakin ingin menjalankan transaksi ini sekarang? Ini akan langsung mencatat ke buku keuangan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Jalankan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formExecuteNow').submit();
            }
        });
    }
</script>
@endpush
