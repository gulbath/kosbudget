@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold">Pengaturan Profil</h3>
        <p class="text-muted">Kelola informasi akun dan kata sandi Anda.</p>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                Informasi Profil
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile" class="rounded-circle border" width="120" height="120" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=22C55E&color=fff&size=120" alt="Profile" class="rounded-circle border" width="120" height="120">
                            @endif
                            
                            @if($user->profile_photo)
                                <button type="button" class="btn btn-sm btn-danger position-absolute bottom-0 end-0 rounded-circle shadow" data-bs-toggle="modal" data-bs-target="#deletePhotoModal" title="Hapus Foto">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="profile_photo" class="form-label small fw-bold">Unggah Foto Baru</label>
                        <input class="form-control" type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Maksimal ukuran 2MB. Format: JPG, PNG, WEBP.</div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-bold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                Ubah Password
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-bold">Password Saat Ini</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="update_password" class="form-label small fw-bold">Password Baru</label>
                        <input type="password" class="form-control" id="update_password" name="password" required>
                    </div>

                    <div class="mb-4">
                        <label for="update_password_confirmation" class="form-label small fw-bold">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="update_password_confirmation" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus Foto -->
@if($user->profile_photo)
<div class="modal fade" id="deletePhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Hapus Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus foto profil ini?
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('profile.photo.destroy') }}">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
