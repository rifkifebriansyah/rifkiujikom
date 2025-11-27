@extends('layouts.master')
@section('content')
<div class="container py-5">
    <div class="form-card p-5 shadow-lg rounded-3 w-100">
        <h1 class="text-center mb-4 fw-bold text-white">Tambah Pelanggan</h1>
        <form action="{{ route('pelanggan.store') }}" method="POST" id="pelangganForm">
            @csrf
            <div class="form-group mb-3">
                <label for="NamaPelanggan" class="fw-semibold">Nama Pelanggan</label>
                <input type="text" name="NamaPelanggan" class="form-control input-modern" placeholder="Masukkan nama pelanggan" required>
            </div>
            <div class="form-group mb-3">
                <label for="Alamat" class="fw-semibold">Alamat</label>
                <textarea name="Alamat" class="form-control input-modern" placeholder="Masukkan alamat" required></textarea>
            </div>
            <div class="form-group mb-4">
                <label for="NomorTelefon" class="fw-semibold">Nomor Telefon</label>
                <input type="text" name="NomorTelefon" class="form-control input-modern" placeholder="Masukkan nomor telefon" required>
            </div>
            <button type="submit" class="btn btn-modern w-100">Simpan</button>
        </form>
    </div>
</div>
<style>
.form-card {
    background: linear-gradient(135deg, #6a11cb, #2575fc); /* ganti warna gradient */
    color: #ffffff;
    border-radius: 12px;
    transition: 0.3s;
}
.form-card:hover {
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    transform: translateY(-5px);
}
.input-modern {
    background: #ffffff;
    border: 2px solid #2575fc;
    border-radius: 6px;
    padding: 10px 12px;
    color: #000000;
    transition: 0.3s;
}
.input-modern:focus {
    outline: none;
    border-color: #6a11cb;
    box-shadow: 0 0 10px rgba(97, 57, 177, 0.6);
}
.btn-modern {
    background: #ff6a00;
    color: #fff;
    font-weight: 600;
    padding: 12px 0;
    border-radius: 8px;
    border: none;
    transition: 0.3s;
}
.btn-modern:hover {
    background: #ff8c42;
    box-shadow: 0 0 15px rgba(255, 106, 0, 0.6);
    transform: translateY(-2px);
}
label {
    color: #ffffff;
}
input::placeholder, textarea::placeholder {
    color: #555555;
}
@media(max-width: 768px) {
    .form-card {
        padding: 30px 20px;
    }
}
</style>
<script>
const form = document.getElementById('pelangganForm');
form.addEventListener('submit', function(e) {
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = 'Menyimpan...';
    btn.style.transform = 'scale(1.05)';
    setTimeout(() => btn.style.transform = 'scale(1)', 300);
});
</script>
@endsection
