@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Target Tabungan</h3>
        <p class="text-muted mb-0">Rencanakan dan wujudkan impian finansial Anda.</p>
    </div>
    <a href="{{ route('financial_goals.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-1"></i> Buat Target Baru
    </a>
</div>

<div class="row">
    @forelse($goals as $goal)
    <div class="col-md-6 col-xl-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex justify-content-center align-items-center text-primary me-3" style="width: 40px; height: 40px;">
                            @if($goal->type === 'emergency_fund') <i class="fas fa-medkit"></i>
                            @elseif($goal->type === 'laptop') <i class="fas fa-laptop"></i>
                            @elseif($goal->type === 'vehicle') <i class="fas fa-car"></i>
                            @elseif($goal->type === 'vacation') <i class="fas fa-plane-departure"></i>
                            @elseif($goal->type === 'education') <i class="fas fa-graduation-cap"></i>
                            @elseif($goal->type === 'house') <i class="fas fa-home"></i>
                            @else <i class="fas fa-bullseye"></i> @endif
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $goal->name }}</h5>
                            <small class="text-muted text-capitalize">{{ str_replace('_', ' ', $goal->type) }}</small>
                        </div>
                    </div>
                    @if($goal->status === 'completed')
                        <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                    @elseif($goal->priority === 'high')
                        <span class="badge bg-danger">Prioritas Tinggi</span>
                    @endif
                </div>
                
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Terkumpul</span>
                    <span>Target</span>
                </div>
                <div class="d-flex justify-content-between fw-bold mb-3">
                    <span class="text-success">{{ \App\Helpers\FormatHelper::rupiah((float)$goal->current_amount) }}</span>
                    <span>{{ \App\Helpers\FormatHelper::rupiah((float)$goal->target_amount) }}</span>
                </div>
                
                <div class="progress mb-3" style="height: 10px; border-radius: 5px;">
                    <div class="progress-bar progress-bar-striped {{ $goal->progress_percentage >= 100 ? 'bg-success' : 'bg-primary' }}" 
                         role="progressbar" 
                         style="width: {{ $goal->progress_percentage }}%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center small mb-4">
                    <span class="text-muted"><i class="far fa-clock me-1"></i> {{ $goal->deadline->format('d M Y') }}</span>
                    <span class="fw-bold {{ $goal->health_status === 'Excellent' || $goal->health_status === 'Good' ? 'text-success' : ($goal->health_status === 'Warning' ? 'text-warning' : 'text-danger') }}">
                        {{ $goal->health_status }}
                    </span>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('financial_goals.show', $goal->id) }}" class="btn btn-outline-primary btn-sm">Lihat Progres</a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135706.png" alt="Empty" width="100" class="mb-4 opacity-50">
                <h5>Belum Ada Target Tabungan</h5>
                <p class="text-muted mb-4">Mulai tetapkan impian Anda dan menabunglah dengan terencana.</p>
                <a href="{{ route('financial_goals.create') }}" class="btn btn-primary">Buat Target Pertama</a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $goals->links() }}
</div>
@endsection
