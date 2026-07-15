@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Pengeluaran</h3>
        <p class="text-muted mb-0">Kelola dan pantau seluruh pengeluaran Anda.</p>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-danger shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah Pengeluaran
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('expenses.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Cari Catatan / Tag</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Ketik kata kunci..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Dompet</label>
                <select name="wallet_id" class="form-select form-select-sm">
                    <option value="">Semua Dompet</option>
                    @foreach($wallets as $wallet)
                        <option value="{{ $wallet->id }}" {{ request('wallet_id') == $wallet->id ? 'selected' : '' }}>{{ $wallet->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-dark w-100"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Kategori</th>
                        <th>Dompet</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Catatan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold d-block">{{ $expense->transaction_date->format('d M Y') }}</span>
                        </td>
                        <td>
                            <span class="badge" style="background-color: {{ $expense->category->color }};">
                                <i class="fas {{ $expense->category->icon }} me-1"></i> {{ $expense->category->name }}
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-wallet text-muted me-1"></i> {{ $expense->wallet->name }}
                        </td>
                        <td class="fw-bold text-danger">
                            - {{ \App\Helpers\FormatHelper::rupiah((float) $expense->amount) }}
                        </td>
                        <td>
                            <span class="text-capitalize small border rounded px-2 py-1 text-muted">{{ str_replace('_', ' ', $expense->payment_method) }}</span>
                        </td>
                        <td>
                            <span class="text-truncate d-inline-block text-muted" style="max-width: 150px;">
                                {{ $expense->note ?? '-' }}
                            </span>
                            @if($expense->tag)
                                <br><small class="text-info">#{{ $expense->tag }}</small>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-sm btn-outline-info" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <img src="https://cdn-icons-png.flaticon.com/512/7504/7504060.png" alt="Empty" width="80" class="mb-3 opacity-50 d-block mx-auto">
                            Belum ada catatan pengeluaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
