@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Edit Target Tabungan</h3>
            <a href="{{ route('financial_goals.show', $goal->id) }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('financial_goals.update', $goal->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    @if(session('error'))
                        <div class="alert alert-danger shadow-sm border-0 mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Impian/Target <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $goal->name) }}" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori / Tipe <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="emergency_fund" {{ $goal->type == 'emergency_fund' ? 'selected' : '' }}>Dana Darurat</option>
                                <option value="laptop" {{ $goal->type == 'laptop' ? 'selected' : '' }}>Laptop / Gadget</option>
                                <option value="vehicle" {{ $goal->type == 'vehicle' ? 'selected' : '' }}>Kendaraan</option>
                                <option value="vacation" {{ $goal->type == 'vacation' ? 'selected' : '' }}>Liburan</option>
                                <option value="education" {{ $goal->type == 'education' ? 'selected' : '' }}>Pendidikan</option>
                                <option value="house" {{ $goal->type == 'house' ? 'selected' : '' }}>Rumah / Properti</option>
                                <option value="other" {{ $goal->type == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Prioritas <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="high" {{ $goal->priority == 'high' ? 'selected' : '' }}>Tinggi</option>
                                <option value="medium" {{ $goal->priority == 'medium' ? 'selected' : '' }}>Menengah</option>
                                <option value="low" {{ $goal->priority == 'low' ? 'selected' : '' }}>Rendah</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total Dana Dibutuhkan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="target_amount" class="form-control form-control-lg" value="{{ old('target_amount', (int)$goal->target_amount) }}" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Batas Waktu (Deadline) <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" class="form-control form-control-lg" value="{{ old('deadline', $goal->deadline->format('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi / Motivasi Singkat (Opsional)</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $goal->description) }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> Perbarui Target Tabungan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
