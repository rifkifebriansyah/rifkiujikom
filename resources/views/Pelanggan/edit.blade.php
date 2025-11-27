@extends('layouts.master')

@section('content')
<div class="container my-4">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-3 animate-fade">
        <h2 class="text-primary fw-bold neon-text">Edit Pelanggan</h2>
    </div>
    <!-- Card -->
    <div class="card shadow-lg border-0 neon-card animate-slide-up">
        <div class="card-body p-4">
            <form action="{{ route('pelanggan.update', $pelanggan->PelangganID) }}"
                  method="POST"
                  class="form-modern">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label neon-label">Nama Pelanggan</label>
                    <input type="text"
                           name="NamaPelanggan"
                           class="form-control input-neon"
                           value="{{ $pelanggan->NamaPelanggan }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label neon-label">Alamat</label>
                    <textarea name="Alamat"
                              class="form-control input-neon"
                              rows="3" required>{{ $pelanggan->Alamat }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label neon-label">Nomor Telepon</label>
                    <input type="text"
                           name="NomorTelefon"
                           class="form-control input-neon"
                           value="{{ $pelanggan->NomorTelefon }}" required>
                </div>
                <button type="submit" class="btn neon-btn w-100 mt-3">
                    Update Data
                </button>
            </form>
        </div>
    </div>
</div>
<style>
.neon-text {
    text-shadow: 0 0 8px #3b82f6;
}
.neon-card {
    border-radius: 15px;
    background: linear-gradient(145deg, #ffffff, #e3f0ff);
    box-shadow:
        0 10px 20px rgba(59,130,246,0.2),
        0 0 10px rgba(59,130,246,0.15);
    transition: .3s ease;
}
.neon-card:hover {
    transform: translateY(-4px);
    box-shadow:
        0 16px 32px rgba(59,130,246,0.35),
        0 0 20px rgba(59,130,246,0.25);
}
.input-neon {
    border-radius: 8px;
    border: 1.8px solid #cbd5e1;
    transition: 0.25s ease;
}
.input-neon:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 10px rgba(59,130,246,0.4);
    transform: scale(1.02);
}
.neon-btn {
    background: linear-gradient(90deg, #3b82f6, #60a5fa);
    border: none;
    color: white;
    padding: 12px 0;
    font-weight: bold;
    border-radius: 8px;
    transition: 0.3s ease;
    box-shadow: 0 6px 18px rgba(59,130,246,0.3);
}
.neon-btn:hover {
    background: linear-gradient(90deg, #1d4ed8, #3b82f6);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59,130,246,0.5);
}
.neon-label {
    font-weight: 600;
    color: #1e3a8a;
}
.animate-fade {
    animation: fadeIn 0.7s ease;
}
.animate-slide-up {
    animation: slideUp 0.6s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<script>
document.querySelector('.neon-btn').addEventListener('click', function() {
    this.style.transform = "scale(0.95)";
    setTimeout(() => { this.style.transform = "scale(1)"; }, 150);
});
</script>
@endsection
