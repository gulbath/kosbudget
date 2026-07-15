@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Tambah Kategori Baru</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-8 mb-3 mb-md-0">
                            <label for="name" class="form-label fw-bold small">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Belanja Bulanan" required>
                        </div>
                        <div class="col-md-4">
                            <label for="type" class="form-label fw-bold small">Tipe <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="icon" class="form-label fw-bold small">Ikon (FontAwesome) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', 'fa-tag') }}" placeholder="fa-tag" required>
                            <div class="form-text">Contoh: fa-utensils, fa-car, fa-shopping-cart</div>
                        </div>
                        <div class="col-md-6">
                            <label for="color" class="form-label fw-bold small">Warna <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color w-100" id="color" name="color" value="{{ old('color', '#3B82F6') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold small">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label fw-bold small" for="is_active">Aktifkan Kategori ini</label>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
