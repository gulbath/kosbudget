@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Smart Dashboard</h2>
        <div>
            <a href="{{ route('incomes.create') }}" class="btn btn-sm btn-success shadow-sm me-2"><i class="fas fa-plus"></i> Income</a>
            <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-danger shadow-sm me-2"><i class="fas fa-minus"></i> Expense</a>
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-file-alt"></i> Reports</a>
        </div>
    </div>

    <!-- Quick Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 border-start border-primary border-4 h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Saldo</div>
                            <div class="h5 mb-0 fw-bold text-dark">{{ \App\Helpers\FormatHelper::rupiah((float)$totalBalance) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 border-start border-success border-4 h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Pemasukan (Bulan Ini)</div>
                            <div class="h5 mb-0 fw-bold text-dark">{{ \App\Helpers\FormatHelper::rupiah((float)$cashFlow['income']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-down fa-2x text-gray-300 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 border-start border-danger border-4 h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Pengeluaran (Bulan Ini)</div>
                            <div class="h5 mb-0 fw-bold text-dark">{{ \App\Helpers\FormatHelper::rupiah((float)$cashFlow['expense']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-up fa-2x text-gray-300 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 border-start border-warning border-4 h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Kesehatan Keuangan</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 fw-bold text-dark">{{ $health['score'] }}%</div>
                                </div>
                                <div class="col px-3">
                                    <div class="progress progress-sm mr-2" style="height: 10px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $health['score'] }}%" aria-valuenow="{{ $health['score'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-heartbeat fa-2x text-gray-300 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Insights -->
    @if(count($insights) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-primary mb-3"><i class="fas fa-lightbulb me-2"></i> Smart Insights</h6>
                    <div class="row">
                        @foreach($insights as $insight)
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="alert alert-{{ $insight['type'] }} border-0 shadow-sm d-flex align-items-start h-100 mb-0">
                                <i class="{{ $insight['icon'] }} fs-4 me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $insight['title'] }}</h6>
                                    <small>{{ $insight['message'] }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Budget Analysis & Goals -->
        <div class="col-lg-8">
            <div class="row">
                <!-- Budget Analysis -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between">
                            <h6 class="fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-primary"></i> Budget Analysis</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2 d-flex justify-content-between">
                                <span>Terpakai</span>
                                <span class="fw-bold">{{ \App\Helpers\FormatHelper::rupiah((float)$budget['total_spent']) }} / {{ \App\Helpers\FormatHelper::rupiah((float)$budget['total_budget']) }}</span>
                            </p>
                            <div class="progress mb-4" style="height: 20px;">
                                <div class="progress-bar {{ $budget['usage_percentage'] > 90 ? 'bg-danger' : 'bg-success' }}" role="progressbar" style="width: {{ $budget['usage_percentage'] }}%">{{ round($budget['usage_percentage']) }}%</div>
                            </div>
                            
                            @if(count($budget['budgets']) > 0)
                                <ul class="list-group list-group-flush">
                                @foreach($budget['budgets']->take(3) as $b)
                                    @php $p = $b->amount > 0 ? ($b->spent_amount / $b->amount) * 100 : 0; @endphp
                                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                        {{ $b->category->name }}
                                        <span class="badge {{ $p > 90 ? 'bg-danger' : 'bg-primary' }} rounded-pill">{{ round($p) }}%</span>
                                    </li>
                                @endforeach
                                </ul>
                            @else
                                <p class="text-muted text-center py-3">Belum ada budget dialokasikan bulan ini.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Goals Projection -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between">
                            <h6 class="fw-bold text-dark"><i class="fas fa-bullseye me-2 text-success"></i> Financial Goals</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-4 text-center">
                                <div>
                                    <h4 class="fw-bold text-success mb-0">{{ $goals['on_track_count'] }}</h4>
                                    <small class="text-muted">On Track</small>
                                </div>
                                <div>
                                    <h4 class="fw-bold text-danger mb-0">{{ $goals['behind_count'] }}</h4>
                                    <small class="text-muted">Behind</small>
                                </div>
                            </div>
                            
                            @if(count($goals['goals_summary']) > 0)
                                @foreach(collect($goals['goals_summary'])->take(3) as $gs)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="fw-bold">{{ $gs['goal']->name }}</small>
                                        <small>{{ round($gs['progress']) }}%</small>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $gs['status'] === 'behind' ? 'bg-warning' : 'bg-success' }}" style="width: {{ $gs['progress'] }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center py-3">Belum ada financial goals yang aktif.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bills & Subscriptions -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="fw-bold text-dark"><i class="fas fa-file-invoice-dollar me-2 text-danger"></i> Tagihan Mendatang (7 Hari)</h6>
                </div>
                <div class="card-body">
                    @if(count($unpaidBills) > 0)
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    @foreach($unpaidBills as $bill)
                                        @php $diff = \Carbon\Carbon::parse($bill->next_due_date)->diffInDays(now()); @endphp
                                    <tr class="border-bottom">
                                        <td>
                                            <div class="fw-bold">{{ $bill->title }}</div>
                                            <small class="text-muted">{{ $bill->category->name ?? 'Lainnya' }}</small>
                                        </td>
                                        <td class="text-end fw-bold text-danger">{{ \App\Helpers\FormatHelper::rupiah((float)$bill->amount) }}</td>
                                        <td class="text-end">
                                            <span class="badge {{ $diff <= 3 ? 'bg-danger' : 'bg-warning' }}">{{ \Carbon\Carbon::parse($bill->next_due_date)->format('d M') }}</span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('bills.show', $bill->id) }}" class="btn btn-sm btn-outline-primary">Bayar</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <p class="text-muted mb-0">Hore! Tidak ada tagihan yang akan jatuh tempo dalam 7 hari ke depan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Timeline & Activity -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="fw-bold text-dark"><i class="fas fa-history me-2 text-info"></i> Financial Timeline</h6>
                </div>
                <div class="card-body overflow-auto" style="max-height: 600px;">
                    <div class="timeline position-relative ps-4" style="border-left: 2px solid #e9ecef;">
                        @forelse($timeline as $log)
                        <div class="timeline-item mb-4 position-relative">
                            <div class="timeline-marker position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -31px; top: 5px; border: 2px solid #fff;"></div>
                            <div class="timeline-content">
                                <div class="text-muted small mb-1">{{ $log->created_at->diffForHumans() }}</div>
                                <h6 class="fw-bold mb-1">{{ $log->action }}</h6>
                                <p class="text-muted small mb-0">{{ $log->description }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted text-center py-3">Belum ada aktivitas tercatat.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
