@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h3 class="fw-bold mb-0">Pusat Notifikasi</h3>
        <p class="text-muted mb-0">Pantau semua pembaruan dan pengingat finansial Anda.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="d-inline-block">
            @csrf
            <button type="submit" class="btn btn-outline-primary shadow-sm">
                <i class="fas fa-check-double me-1"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('notifications.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold">Cari Judul / Pesan</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Contoh: budget, pemasukan" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Jenis Notifikasi</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark w-100"><i class="fas fa-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="list-group list-group-flush rounded-bottom">
        @forelse($notifications as $notif)
            <div class="list-group-item p-3 {{ $notif->is_read ? 'bg-white' : 'bg-primary-subtle' }}">
                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 40px; height: 40px; background-color: {{ $notif->color ?? '#6c757d' }};">
                            <i class="fas {{ $notif->icon ?? 'fa-bell' }}"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold {{ $notif->is_read ? 'text-dark' : 'text-primary' }}">{{ $notif->title }}</h6>
                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }} ({{ $notif->type }})</small>
                        </div>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @if(!$notif->is_read)
                            <form action="{{ route('notifications.markAsRead', $notif->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success border-0" title="Tandai Dibaca"><i class="fas fa-check"></i></button>
                            </form>
                        @endif
                        @if($notif->action_url)
                            <a href="{{ $notif->action_url }}" class="btn btn-sm btn-outline-primary border-0" title="Buka Tautan"><i class="fas fa-external-link-alt"></i></a>
                        @endif
                        <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                <p class="mb-0 text-muted ms-5 ps-2">{{ $notif->message }}</p>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <img src="https://cdn-icons-png.flaticon.com/512/7504/7504060.png" alt="Empty" width="80" class="mb-3 opacity-50 d-block mx-auto">
                Tidak ada notifikasi yang ditemukan.
            </div>
        @endforelse
    </div>
    <div class="card-footer bg-white py-3 border-top-0">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
