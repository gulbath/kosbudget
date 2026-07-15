@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Buat Target Tabungan</h3>
            <a href="{{ route('financial_goals.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('financial_goals.store') }}" method="POST">
                    @csrf
                    
                    @if(session('error'))
                        <div class="alert alert-danger shadow-sm border-0 mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Impian/Target <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Beli Macbook Pro" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori / Tipe <span class="text-danger">*</span></label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="emergency_fund">Dana Darurat</option>
                                <option value="laptop">Laptop / Gadget</option>
                                <option value="vehicle">Kendaraan</option>
                                <option value="vacation">Liburan</option>
                                <option value="education">Pendidikan</option>
                                <option value="house">Rumah / Properti</option>
                                <option value="other" selected>Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Prioritas <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                <option value="high">Tinggi</option>
                                <option value="medium" selected>Menengah</option>
                                <option value="low">Rendah</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total Dana Dibutuhkan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="target_amount" class="form-control form-control-lg @error('target_amount') is-invalid @enderror" value="{{ old('target_amount') }}" min="1" required>
                            @error('target_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Batas Waktu (Deadline) <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" class="form-control form-control-lg @error('deadline') is-invalid @enderror" value="{{ old('deadline') }}" required>
                            @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi / Motivasi Singkat (Opsional)</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Target Tabungan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
