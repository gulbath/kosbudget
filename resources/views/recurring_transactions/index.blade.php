@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Transaksi Berulang</h3>
    <a href="{{ route('recurring_transactions.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah Transaksi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Transaksi</th>
                        <th>Kategori</th>
                        <th>Dompet</th>
                        <th>Nominal</th>
                        <th>Frekuensi</th>
                        <th>Jadwal Berikutnya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $trx->title }}</div>
                            <small class="text-muted {{ $trx->type === 'income' ? 'text-success' : 'text-danger' }}">
                                <i class="fas {{ $trx->type === 'income' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i> {{ ucfirst($trx->type) }}
                            </small>
                        </td>
                        <td><span class="badge bg-secondary">{{ $trx->category->name }}</span></td>
                        <td>{{ $trx->wallet->name }}</td>
                        <td class="fw-bold {{ $trx->type === 'income' ? 'text-success' : 'text-danger' }}">
                            {{ \App\Helpers\FormatHelper::rupiah((float)$trx->amount) }}
                        </td>
                        <td>
                            {{ ucfirst($trx->frequency) }}
                            @if($trx->frequency === 'custom')
                                ({{ $trx->interval_value }} hari)
                            @endif
                        </td>
                        <td>
                            @if($trx->status === 'active')
                                @php
                                    $dueDate = \Carbon\Carbon::parse($trx->next_run_at);
                                    $diff = \Carbon\Carbon::today()->diffInDays($dueDate, false);
                                @endphp
                                <span class="fw-bold {{ $diff <= 3 && $diff >= 0 ? 'text-warning' : ($diff < 0 ? 'text-danger' : '') }}">
                                    {{ $dueDate->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $trx->status === 'active' ? 'bg-success' : ($trx->status === 'paused' ? 'bg-warning' : 'bg-secondary') }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('recurring_transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-sync fa-3x mb-3 text-light"></i>
                            <p>Belum ada transaksi berulang terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
