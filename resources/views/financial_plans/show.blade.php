@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Rencana Keuangan</h3>
    <div>
        <a href="{{ route('financial_plans.edit', $plan->id) }}" class="btn btn-primary shadow-sm me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('financial_plans.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Ringkasan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold border-bottom pb-2 mb-3">{{ $plan->name }}</h5>
                <h6 class="text-muted mb-4"><i class="far fa-calendar-alt me-2"></i> {{ date('F', mktime(0, 0, 0, $plan->month, 10)) }} {{ $plan->year }}</h6>
                
                <div class="mb-3">
                    <span class="text-muted d-block small">Kesehatan Anggaran</span>
                    <div class="d-flex align-items-center mt-1">
                        <h2 class="fw-bold mb-0 me-3 {{ $plan->budget_health < 50 ? 'text-danger' : ($plan->budget_health < 80 ? 'text-warning' : 'text-success') }}">
                            {{ $plan->budget_health }}%
                        </h2>
                        <div class="flex-grow-1">
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar {{ $plan->budget_health < 50 ? 'bg-danger' : ($plan->budget_health < 80 ? 'bg-warning' : 'bg-success') }}" role="progressbar" style="width: {{ $plan->budget_health }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Pemasukan</span>
                    <span class="fw-bold text-success">{{ \App\Helpers\FormatHelper::rupiah((float)$plan->total_income) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Alokasi Budget</span>
                    <span class="fw-bold">{{ \App\Helpers\FormatHelper::rupiah((float)$plan->total_budget) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Sisa Dana Tersedia</span>
                    <span class="fw-bold text-primary">{{ \App\Helpers\FormatHelper::rupiah((float)$plan->remaining_budget) }}</span>
                </div>
                
                @if($plan->remaining_budget == 0)
                <div class="alert alert-success mt-4 mb-0 text-center small">
                    <i class="fas fa-check-circle"></i> Anggaran telah dikelola menggunakan pendekatan Zero-Based Budgeting.
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Budget Allocations Progress -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-4">Penggunaan Anggaran per Kategori</h5>
                
                @foreach($plan->budgetAllocations as $alloc)
                @php
                    $percentage = ($alloc->allocated_amount > 0) ? ($alloc->used_amount / $alloc->allocated_amount) * 100 : 0;
                    $percentage = min(100, $percentage); // cap at 100% for progress bar
                    
                    $bgClass = 'bg-success';
                    $textClass = 'text-success';
                    if ($alloc->status === 'warning') {
                        $bgClass = 'bg-warning';
                        $textClass = 'text-warning';
                    } elseif ($alloc->status === 'exceeded') {
                        $bgClass = 'bg-danger';
                        $textClass = 'text-danger';
                    }
                @endphp
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            <span class="badge" style="background-color: {{ $alloc->category->color }};">
                                <i class="fas {{ $alloc->category->icon }} me-1"></i> {{ $alloc->category->name }}
                            </span>
                            @if($alloc->status === 'warning')
                                <span class="badge bg-warning text-dark ms-2"><i class="fas fa-exclamation-triangle"></i> Hampir Habis</span>
                            @elseif($alloc->status === 'exceeded')
                                <span class="badge bg-danger ms-2"><i class="fas fa-times-circle"></i> Melebihi Batas</span>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="fw-bold {{ $textClass }}">{{ \App\Helpers\FormatHelper::rupiah((float)$alloc->used_amount) }}</span>
                            <span class="text-muted small"> / {{ \App\Helpers\FormatHelper::rupiah((float)$alloc->allocated_amount) }}</span>
                        </div>
                    </div>
                    
                    <div class="progress" style="height: 12px; border-radius: 6px;">
                        <div class="progress-bar progress-bar-striped {{ $bgClass }}" role="progressbar" style="width: {{ $percentage }}%"></div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-muted">Batas peringatan: {{ $alloc->warning_percentage }}%</small>
                        <small class="fw-bold {{ $alloc->remaining_amount < 0 ? 'text-danger' : 'text-muted' }}">
                            Sisa: {{ \App\Helpers\FormatHelper::rupiah((float)$alloc->remaining_amount) }}
                        </small>
                    </div>
                </div>
                @endforeach
                
                @if($plan->budgetAllocations->isEmpty())
                <div class="text-center py-5 text-muted">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135706.png" alt="Empty" width="80" class="mb-3 opacity-50">
                    <p>Tidak ada alokasi kategori untuk rencana ini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
