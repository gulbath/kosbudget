@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Target Tabungan</h3>
    <div>
        <a href="{{ route('financial_goals.edit', $goal->id) }}" class="btn btn-primary shadow-sm me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('financial_goals.index') }}" class="btn btn-outline-secondary shadow-sm">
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
        <!-- Ringkasan Target -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle bg-light d-flex justify-content-center align-items-center text-primary me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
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
                        <span class="badge {{ $goal->status === 'completed' ? 'bg-success' : 'bg-primary' }}">
                            {{ ucfirst($goal->status) }}
                        </span>
                    </div>
                </div>

                <div class="mb-4 text-center">
                    <p class="text-muted small mb-1">Progres Terkumpul</p>
                    <h2 class="fw-bold text-success mb-0">{{ \App\Helpers\FormatHelper::rupiah((float)$goal->current_amount) }}</h2>
                    <p class="text-muted small">dari {{ \App\Helpers\FormatHelper::rupiah((float)$goal->target_amount) }}</p>
                </div>
                
                <div class="progress mb-2" style="height: 15px; border-radius: 7.5px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated {{ $goal->progress_percentage >= 100 ? 'bg-success' : 'bg-primary' }}" 
                         role="progressbar" 
                         style="width: {{ $goal->progress_percentage }}%">
                         {{ number_format($goal->progress_percentage, 1) }}%
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="far fa-clock me-2"></i> Batas Waktu:</span>
                    <span class="fw-bold">{{ $goal->deadline->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-heartbeat me-2"></i> Kesehatan Goal:</span>
                    <span class="fw-bold {{ $goal->health_status === 'Excellent' || $goal->health_status === 'Good' ? 'text-success' : ($goal->health_status === 'Warning' ? 'text-warning' : 'text-danger') }}">
                        {{ $goal->health_status }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="fas fa-chart-line me-2"></i> Proyeksi Tercapai:</span>
                    <span class="fw-bold">
                        @if($goal->projection_months === 0)
                            Selesai!
                        @elseif($goal->projection_months === null)
                            Belum Ada Data
                        @else
                            {{ $goal->projection_months }} bulan lagi
                        @endif
                    </span>
                </div>
            </div>
        </div>

        @if($goal->status !== 'completed' && $goal->status !== 'cancelled')
        <!-- Form Tambah Kontribusi -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h6 class="fw-bold mb-0"><i class="fas fa-plus-circle me-1"></i> Tambah Tabungan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('goal_contributions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="financial_goal_id" value="{{ $goal->id }}">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Sumber Dana (Dompet) <span class="text-danger">*</span></label>
                        <select name="wallet_id" class="form-select form-select-sm" required>
                            <option value="">Pilih Dompet...</option>
                            @foreach($wallets as $wallet)
                                <option value="{{ $wallet->id }}">{{ $wallet->name }} ({{ \App\Helpers\FormatHelper::rupiah((float)$wallet->current_balance) }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jumlah Ditabung (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control form-control-sm" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="contribution_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="note" class="form-control form-control-sm">
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">Simpan ke Tabungan</button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-8">
        <!-- Chart Kontribusi -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-4">Grafik Pertumbuhan Tabungan</h5>
                <canvas id="contributionChart" height="100"></canvas>
            </div>
        </div>

        <!-- Tabel Riwayat Kontribusi -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Riwayat Kontribusi</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Dompet</th>
                                <th>Catatan</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contributions as $contrib)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($contrib->contribution_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary"><i class="fas fa-wallet me-1"></i> {{ $contrib->wallet->name }}</span>
                                </td>
                                <td>{{ $contrib->note ?? '-' }}</td>
                                <td class="fw-bold text-success">+ {{ \App\Helpers\FormatHelper::rupiah((float)$contrib->amount) }}</td>
                                <td>
                                    @if($goal->status !== 'completed' && $goal->status !== 'cancelled')
                                    <form action="{{ route('goal_contributions.destroy', $contrib->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kontribusi ini? Uang akan dikembalikan ke dompet terkait.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat menabung. Ayo mulai sisihkan uang Anda!</td>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data Preparation for Chart
        const contributions = @json($contributions->reverse()->values());
        
        let labels = [];
        let dataPoints = [];
        let cumulative = 0;
        
        if (contributions.length > 0) {
            contributions.forEach(c => {
                labels.push(c.contribution_date);
                cumulative += parseFloat(c.amount);
                dataPoints.push(cumulative);
            });
        }
        
        const ctx = document.getElementById('contributionChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Terkumpul',
                    data: dataPoints,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: {{ $goal->target_amount }},
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
