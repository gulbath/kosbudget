@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold mb-0">Pemasukan</h3>
        <p class="text-muted mb-0">Kelola riwayat pemasukan Anda.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('incomes.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-1"></i> Tambah Pemasukan
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('incomes.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Catatan/Tag" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Dompet</label>
                <select name="wallet_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($wallets as $wallet)
                        <option value="{{ $wallet->id }}" {{ request('wallet_id') == $wallet->id ? 'selected' : '' }}>{{ $wallet->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                        <th class="ps-4">Tanggal</th>
                        <th>Kategori</th>
                        <th>Wallet</th>
                        <th>Nominal</th>
                        <th>Tag</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomes as $income)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold d-block">{{ $income->transaction_date->format('d M Y') }}</span>
                            <small class="text-muted">{{ $income->payment_method }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; background-color: {{ $income->category->color ?? '#6c757d' }};">
                                    <i class="fas {{ $income->category->icon ?? 'fa-tag' }} small"></i>
                                </div>
                                <span>{{ $income->category->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><i class="fas fa-wallet me-1"></i> {{ $income->wallet->name }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">+ {{ \App\Helpers\FormatHelper::rupiah((float) $income->amount) }}</span>
                        </td>
                        <td>
                            @if($income->tag)
                                <span class="badge bg-secondary-subtle text-secondary">{{ $income->tag }}</span>
                            @else
                                -
                            @endif
                            @if($income->attachment)
                                <i class="fas fa-paperclip text-muted ms-1" title="Ada lampiran"></i>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('incomes.show', $income->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('incomes.edit', $income->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" class="delete-form d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <img src="https://cdn-icons-png.flaticon.com/512/7504/7504060.png" alt="Empty" width="80" class="mb-3 opacity-50 d-block mx-auto">
                            Belum ada riwayat pemasukan.<br>
                            <a href="{{ route('incomes.create') }}" class="btn btn-sm btn-primary mt-2">Buat Sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $incomes->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Hapus Pemasukan?',
                text: "Pemasukan yang dihapus akan mengurangi kembali saldo Wallet Anda secara otomatis!",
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
