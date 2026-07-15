@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Aktivitas</h3>
            <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-secondary me-2">{{ $log->module }}</span>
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
                    </div>
                    <div class="text-muted small">
                        {{ $log->created_at->format('d M Y, H:i:s') }}
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold">{{ $log->description }}</h5>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted small fw-bold mb-1"><i class="fas fa-globe me-1"></i> Alamat IP</p>
                        <p class="mb-0">{{ $log->ip_address ?? 'Tidak diketahui' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small fw-bold mb-1"><i class="fas fa-laptop me-1"></i> Perangkat (User Agent)</p>
                        <p class="mb-0 small text-break">{{ $log->user_agent ?? 'Tidak diketahui' }}</p>
                    </div>
                </div>
                
                @if($log->old_data || $log->new_data)
                <hr>
                <div class="row">
                    @if($log->old_data)
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small fw-bold mb-2">Data Lama (Sebelum Perubahan)</p>
                        <div class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                            <pre class="mb-0 small"><code>{{ json_encode($log->old_data, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    </div>
                    @endif
                    @if($log->new_data)
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small fw-bold mb-2">Data Baru (Setelah Perubahan)</p>
                        <div class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                            <pre class="mb-0 small"><code>{{ json_encode($log->new_data, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
