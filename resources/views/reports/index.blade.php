@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Report Center</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                    <div class="text-primary mb-3">
                        <i class="fas fa-file-export fa-4x"></i>
                    </div>
                    <h5 class="fw-bold">Export Laporan Keuangan</h5>
                    <p class="text-muted">Unduh riwayat transaksi pemasukan dan pengeluaran Anda.</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('reports.export') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Dari Tanggal</label>
                                <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-01') }}" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Sampai Tanggal</label>
                                <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-t') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <button type="submit" name="format" value="pdf" class="btn btn-danger w-100 py-3 fw-bold shadow-sm">
                                    <i class="fas fa-file-pdf me-2 fs-5"></i> Download PDF
                                </button>
                            </div>
                            <div class="col-md-6 mb-3">
                                <button type="submit" name="format" value="csv" class="btn btn-success w-100 py-3 fw-bold shadow-sm">
                                    <i class="fas fa-file-excel me-2 fs-5"></i> Download Excel (CSV)
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
