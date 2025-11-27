@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 fw-bold text-dark">Pelanggan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">Home</a></li>
                        <li class="breadcrumb-item active text-dark">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="table-container p-3">
            <div class="d-flex justify-content-between mb-3 align-items-center">
                <h3 class="fw-bold text-dark">Daftar Pelanggan</h3>
                <a href="{{ route('pelanggan.create') }}" class="btn btn-add">Tambah Pelanggan</a>
            </div>
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-hover table-custom mb-0 text-center w-100">
                    <thead class="table-header">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Nomor Telefon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pelanggans as $p)
                        <tr class="table-row-animate">
                            <td>{{ $p->PelangganID }}</td>
                            <td>{{ $p->NamaPelanggan }}</td>
                            <td>{{ $p->Alamat }}</td>
                            <td>{{ $p->NomorTelefon }}</td>
                            <td>
                                <a href="{{ route('pelanggan.edit', $p->PelangganID) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('pelanggan.destroy', $p->PelangganID) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($pelanggans->isEmpty())
                    <div class="p-4 text-center text-secondary">Belum ada data pelanggan.</div>
                @endif
            </div>
        </div>
    </section>
</div>
{{-- ====================== CSS ======================= --}}
<style>
.table-container {
    width: 100%;
}
/* Tombol Tambah */
.btn-add {
    background: linear-gradient(90deg, #4facfe, #00f2fe);
    color: #fff;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 6px;
    border: none;
    transition: 0.3s;
}
.btn-add:hover {
    background: linear-gradient(90deg, #00f2fe, #4facfe);
    box-shadow: 0 0 10px rgba(0, 242, 254, 0.6);
}

/* Tabel */
.table-custom {
    background: #ffffff;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.95rem;
}
.table-header {
    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color: #fff;
    font-weight: 600;
}
.table-row-animate {
    transition: all 0.3s ease;
}
.table-row-animate:hover {
    background: #f0f8ff;
    transform: translateY(-1px);
    cursor: pointer;
}
/* Text */
.table-custom td, .table-custom th {
    color: #333;
    vertical-align: middle;
}
/* Tombol Edit / Delete */
.btn-edit, .btn-delete {
    padding: 5px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: 0.3s ease;
    border: none;
}

.btn-edit {
    background: #e0f0ff;
    color: #0072ff;
}
.btn-edit:hover {
    background: #c0e4ff;
    box-shadow: 0 0 8px rgba(0, 114, 255, 0.4);
}
.btn-delete {
    background: #ffb3b3;
    color: #fff;
}
.btn-delete:hover {
    background: #ff8080;
}
@media(max-width: 768px) {
    .table-header th {
        font-size: 0.85rem;
    }
    .btn-add {
        padding: 6px 12px;
        font-size: 0.85rem;
    }
}
</style>
<script>
document.querySelectorAll(".table-row-animate").forEach(row => {
    row.addEventListener("click", () => {
        row.style.background = "#d0ebff";
        setTimeout(() => row.style.background = "", 300);
    });
});
</script>
@endsection
