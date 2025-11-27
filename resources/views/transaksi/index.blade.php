@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 fw-bold text-dark">Transaksi</h1>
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
    <section class="content">
        <div class="table-container p-3">
            <div class="d-flex justify-content-between mb-3 align-items-center">
                <h3 class="fw-bold text-dark">Transaksi</h3>
                <a href="{{ route('transaksi.create') }}" class="btn btn-add">Tambah Transaksi</a>
            </div>
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-hover table-custom mb-0 text-center w-100">
                      <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>Nama Admin</th>
                                <th>Tgl Transaksi</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksi as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $t->id_transaksi }}</td>
                                    <td>{{ $t->admin->nama_admin ?? '-' }}</td>
                                    <td>{{ $t->tgl_transaksi }}</td>
                                    <td>{{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                    <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
             </div>
</section>
</div>
<style>
.table-container {
    width: 100%;
}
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
.table-custom td, .table-custom th {
    color: #333;
    vertical-align: middle;
}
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
