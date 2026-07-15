@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold mb-0">Riwayat Aktivitas</h3>
        <p class="text-muted mb-0">Pantau seluruh perubahan yang Anda lakukan pada sistem.</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('activity-logs.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Cari Deskripsi</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Contoh: login, wallet" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Modul</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Aksi</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ ucfirst($act) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Rentang Tanggal</label>
                <div class="input-group input-group-sm">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    <span class="input-group-text">-</span>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-dark w-100"><i class="fas fa-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP / Device</th>
                        <th class="text-end pe-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold d-block">{{ $log->created_at->format('d M Y') }}</span>
                            <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $log->module }}</span>
                        </td>
                        <td>
                            @if($log->action == 'create')
                                <span class="badge bg-success-subtle text-success border"><i class="fas fa-plus me-1"></i> Create</span>
                            @elseif($log->action == 'update')
                                <span class="badge bg-primary-subtle text-primary border"><i class="fas fa-edit me-1"></i> Update</span>
                            @elseif($log->action == 'delete')
                                <span class="badge bg-danger-subtle text-danger border"><i class="fas fa-trash me-1"></i> Delete</span>
                            @elseif($log->action == 'login')
                                <span class="badge bg-info-subtle text-info border"><i class="fas fa-sign-in-alt me-1"></i> Login</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border"><i class="fas fa-sign-out-alt me-1"></i> Logout</span>
                            @endif
                        </td>
                        <td>
                            {{ $log->description }}
                        </td>
                        <td>
                            <small class="d-block text-muted"><i class="fas fa-globe me-1"></i> {{ $log->ip_address }}</small>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('activity-logs.show', $log->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <img src="https://cdn-icons-png.flaticon.com/512/7504/7504060.png" alt="Empty" width="80" class="mb-3 opacity-50 d-block mx-auto">
                            Tidak ada riwayat aktivitas yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection
