@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Rencana Keuangan</h3>
        <p class="text-muted mb-0">Kelola target dan anggaran bulanan Anda (Zero-Based Budgeting).</p>
    </div>
    <a href="{{ route('financial_plans.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-1"></i> Buat Rencana
    </a>
</div>

<div class="row">
    @forelse($plans as $plan)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold mb-0 text-truncate" style="max-width: 70%;">{{ $plan->name }}</h5>
                    <span class="badge {{ $plan->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($plan->status) }}
                    </span>
                </div>
                
                <h6 class="text-muted mb-4"><i class="far fa-calendar-alt me-2"></i> {{ date('F', mktime(0, 0, 0, $plan->month, 10)) }} {{ $plan->year }}</h6>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Total Pemasukan:</span>
                        <span class="fw-bold">{{ \App\Helpers\FormatHelper::rupiah((float)$plan->total_income) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Total Dialokasikan:</span>
                        <span class="fw-bold text-primary">{{ \App\Helpers\FormatHelper::rupiah((float)$plan->total_budget) }}</span>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-bold">Kesehatan Anggaran</span>
                        <span class="fw-bold {{ $plan->budget_health < 50 ? 'text-danger' : ($plan->budget_health < 80 ? 'text-warning' : 'text-success') }}">
                            {{ $plan->budget_health }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar {{ $plan->budget_health < 50 ? 'bg-danger' : ($plan->budget_health < 80 ? 'bg-warning' : 'bg-success') }}" 
                             role="progressbar" 
                             style="width: {{ $plan->budget_health }}%"></div>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('financial_plans.show', $plan->id) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135706.png" alt="Empty" width="100" class="mb-4 opacity-50">
                <h5>Belum Ada Rencana Keuangan</h5>
                <p class="text-muted mb-4">Mulai rencanakan anggaran bulanan Anda menggunakan metode Zero-Based Budgeting.</p>
                <a href="{{ route('financial_plans.create') }}" class="btn btn-primary">Buat Rencana Pertama</a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $plans->links() }}
</div>
@endsection
