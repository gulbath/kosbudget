@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold mb-0">Daftar Wallet</h3>
        <p class="text-muted mb-0">Kelola dompet dan rekening Anda.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <div class="d-inline-block bg-white border rounded p-2 me-3 shadow-sm">
            <span class="text-muted small">Total Saldo:</span>
            <span class="fw-bold text-success ms-2">{{ \App\Helpers\FormatHelper::rupiah($totalBalance) }}</span>
        </div>
        <a href="{{ route('wallets.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Wallet
        </a>
    </div>
</div>

<div class="row">
    @forelse($wallets as $wallet)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0 position-relative {{ !$wallet->is_active ? 'opacity-75 bg-light' : '' }}">
            @if(!$wallet->is_active)
            <div class="position-absolute top-0 end-0 p-2">
                <span class="badge bg-secondary">Nonaktif</span>
            </div>
            @endif
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 48px; height: 48px; background-color: {{ $wallet->color ?? '#22C55E' }};">
                        <i class="fas {{ $wallet->icon ?? 'fa-wallet' }} fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-truncate" style="max-width: 180px;">{{ $wallet->name }}</h5>
                        <p class="text-muted small mb-0">{{ $wallet->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <span class="text-muted small d-block">Saldo Saat Ini</span>
                    <h4 class="fw-bold mb-0">{{ \App\Helpers\FormatHelper::rupiah((float) $wallet->current_balance) }}</h4>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                <div class="d-flex gap-2">
                    <a href="{{ route('wallets.show', $wallet->id) }}" class="btn btn-sm btn-outline-info flex-fill">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                    <a href="{{ route('wallets.edit', $wallet->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('wallets.destroy', $wallet->id) }}" method="POST" class="flex-fill d-grid delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <img src="https://cdn-icons-png.flaticon.com/512/7504/7504060.png" alt="Empty Wallet" width="120" class="mb-3 opacity-50">
        <h5 class="fw-bold text-muted">Belum ada Wallet</h5>
        <p class="text-muted mb-4">Anda belum menambahkan dompet atau rekening apapun.</p>
        <a href="{{ route('wallets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Buat Wallet Pertama
        </a>
    </div>
    @endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Hapus Wallet?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
