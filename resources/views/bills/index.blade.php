@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Tagihan & Langganan</h3>
    <a href="{{ route('bills.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah Tagihan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm border-0 mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="mb-3 opacity-75">Forecast 30 Hari</h6>
                <h3 class="fw-bold mb-1">{{ \App\Helpers\FormatHelper::rupiah((float)$forecast['30_days']['total_amount']) }}</h3>
                <small>{{ $forecast['30_days']['count'] }} tagihan akan jatuh tempo</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-info text-white h-100">
            <div class="card-body">
                <h6 class="mb-3 opacity-75">Forecast 60 Hari</h6>
                <h3 class="fw-bold mb-1">{{ \App\Helpers\FormatHelper::rupiah((float)$forecast['60_days']['total_amount']) }}</h3>
                <small>{{ $forecast['60_days']['count'] }} tagihan akan jatuh tempo</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-secondary text-white h-100">
            <div class="card-body">
                <h6 class="mb-3 opacity-75">Forecast 90 Hari</h6>
                <h3 class="fw-bold mb-1">{{ \App\Helpers\FormatHelper::rupiah((float)$forecast['90_days']['total_amount']) }}</h3>
                <small>{{ $forecast['90_days']['count'] }} tagihan akan jatuh tempo</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Tagihan</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Siklus</th>
                        <th>Jatuh Tempo Berikutnya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills as $bill)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $bill->name }}</div>
                            <small class="text-muted">{{ ucfirst($bill->type) }}</small>
                        </td>
                        <td><span class="badge bg-secondary">{{ $bill->category->name }}</span></td>
                        <td class="fw-bold">{{ \App\Helpers\FormatHelper::rupiah((float)$bill->amount) }}</td>
                        <td>{{ ucfirst($bill->billing_cycle) }}</td>
                        <td>
                            @php
                                $dueDate = \Carbon\Carbon::parse($bill->next_due_date);
                                $diff = \Carbon\Carbon::today()->diffInDays($dueDate, false);
                            @endphp
                            <span class="fw-bold {{ $diff <= 3 ? 'text-danger' : 'text-dark' }}">
                                {{ $dueDate->format('d M Y') }}
                            </span>
                            @if($diff < 0)
                                <br><small class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Terlambat</small>
                            @elseif($diff == 0)
                                <br><small class="text-warning fw-bold"><i class="fas fa-clock"></i> Hari Ini!</small>
                            @else
                                <br><small class="text-muted">{{ $diff }} hari lagi</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $bill->status === 'active' ? 'bg-success' : ($bill->status === 'paused' ? 'bg-warning' : 'bg-secondary') }}">
                                {{ ucfirst($bill->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('bills.show', $bill->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-file-invoice fa-3x mb-3 text-light"></i>
                            <p>Belum ada tagihan terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $bills->links() }}
        </div>
    </div>
</div>
@endsection
