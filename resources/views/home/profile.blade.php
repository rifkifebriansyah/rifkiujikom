@extends('layouts.master')
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>✔ Sukses!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="card profile-card shadow-lg border-0 overflow-hidden">
                <div class="profile-header text-center p-5">
                    <img src="{{ $user->profile_photo_url ?? asset('assets/img/avatar3.png') }}"
                         class="profile-avatar mb-3">
                    <h3 class="fw-bold text-white">{{ $user->name }}</h3>
                    <p class="text-white-50">{{ $user->email }}</p>
                    @if($user->phone)
                        <p class="text-white-50">{{ $user->phone }}</p>
                    @endif
                </div>
                <div class="card-body p-5 bg-light">
                    <h5 class="fw-bold mb-4">Update Profil</h5>
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Telepon</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Alamat</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Foto Profil</label>
                                <input type="file" name="photo" class="form-control">
                                <small class="text-muted">Biarkan kosong jika tidak ingin diganti</small>
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-gradient btn-lg shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<style>
.profile-card {
    border-radius: 1rem;
    overflow: hidden;
    background: linear-gradient(135deg, #3b82f6, #9333ea);
}
.profile-header {
    background: linear-gradient(135deg, #6366f1, #3b82f6);
    color: white;
    border-bottom: 4px solid rgba(255,255,255,0.3);
}
.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 4px solid #fff;
    box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.25);
    transition: all 0.3s ease;
}
.profile-avatar:hover {
    transform: scale(1.1);
    box-shadow: 0 0.8rem 2rem rgba(0,0,0,0.3);
}
.form-control {
    border-radius: 0.5rem;
    border: 1px solid #ddd;
    transition: all 0.2s ease;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59,130,246,0.25);
}
.btn-gradient {
    background: linear-gradient(135deg, #3b82f6, #9333ea);
    color: white;
    font-weight: 600;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}
.btn-gradient:hover {
    background: linear-gradient(135deg, #9333ea, #3b82f6);
    transform: translateY(-2px);
}
@media (max-width: 768px) {
    .profile-avatar {
        width: 120px;
        height: 120px;
    }
}
</style>
@endsection
