@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Detail Kategori</h3>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-3 shadow-sm" style="width: 80px; height: 80px; background-color: {{ $category->color ?? '#6c757d' }};">
                    <i class="fas {{ $category->icon ?? 'fa-tag' }} fa-2x"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $category->name }}</h4>
                <div class="mb-3">
                    @if($category->type === 'income')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">Pemasukan</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">Pengeluaran</span>
                    @endif
                    
                    @if($category->is_default)
                        <span class="badge bg-secondary px-3 py-2 ms-2">Bawaan Sistem</span>
                    @endif
                </div>
                
                <p class="text-muted">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
                
                <div class="mt-4 pt-4 border-top">
                    <div class="row text-start">
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block small">Status Aktif</span>
                            <span class="fw-bold {{ $category->is_active ? 'text-success' : 'text-muted' }}">
                                {{ $category->is_active ? 'Ya, Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block small">Warna HEX</span>
                            <span class="fw-bold">{{ $category->color }}</span>
                        </div>
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block small">Ikon</span>
                            <span class="fw-bold"><i class="fas {{ $category->icon }} me-1"></i> {{ $category->icon }}</span>
                        </div>
                        <div class="col-6 mb-3">
                            <span class="text-muted d-block small">Dibuat Pada</span>
                            <span class="fw-bold">{{ $category->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
