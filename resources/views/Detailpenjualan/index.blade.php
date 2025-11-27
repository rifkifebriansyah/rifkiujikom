@extends('layouts.master')
@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-dark">Daftar Detail Penjualan</h2>
        <a href="{{ route('detailpenjualan.create') }}" class="btn btn-primary btn-glow">Tambah Detail</a>
    </div>
    <div class="card shadow-sm card-glow">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 table-modern text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>DetailID</th>
                        <th>PenjualanID</th>
                        <th>ProdukID</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $detail)
                        <tr class="table-row">
                            <td>{{ $detail->DetailPenjualanID }}</td>
                            <td>{{ $detail->DetailID }}</td>
                            <td>{{ $detail->PenjualanID }}</td>
                            <td>{{ $detail->ProdukID }}</td>
                            <td>{{ $detail->JumlahProduk }}</td>
                            <td>{{ $detail->Subtotal }}</td>
                            <td>
                                <a href="{{ route('detailpenjualan.edit', $detail->DetailPenjualanID) }}" class="btn btn-edit btn-sm btn-glow">Edit</a>
                                <form action="{{ route('detailpenjualan.destroy', $detail->DetailPenjualanID) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete btn-sm btn-glow">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
.card-glow {
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
    transition: all 0.3s ease;
    background-color: #ffffff;
}
.card-glow:hover {
    box-shadow: 0 15px 40px rgba(0, 212, 255, 0.5);
    transform: translateY(-5px);
}
.table-modern {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.table-modern thead tr {
    background: linear-gradient(90deg, #00d4ff, #1ecaff);
    color: #ffffff;
    font-weight: 600;
}
.table-modern tbody tr {
    transition: all 0.3s ease;
    cursor: pointer;
}
.table-modern tbody tr:hover {
    background: #e0f7ff;
    transform: scale(1.02);
    box-shadow: 0 5px 12px rgba(0, 212, 255, 0.2);
}
.btn-glow {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 212, 255, 0.2);
}
.btn-glow:hover {
    box-shadow: 0 6px 25px rgba(0, 212, 255, 0.5);
    transform: translateY(-2px);
}
.btn-edit {
    background: #00d4ff;
    border: none;
    color: #ffffff;
}
.btn-edit:hover {
    background: #1ecaff;
    box-shadow: 0 0 12px rgba(0, 212, 255, 0.6);
}

.btn-delete {
    background: #ff5252;
    border: none;
    color: #ffffff;
}
.btn-delete:hover {
    background: #ef4444;
}
.table-row.active {
    animation: rowHighlight 0.5s ease forwards;
}
@keyframes rowHighlight {
    0% { background-color: #c0f0ff; }
    100% { background-color: transparent; }
}
</style>
<script>
document.querySelectorAll('.table-row').forEach(row => {
    row.addEventListener('click', () => {
        row.classList.add('active');
        setTimeout(() => row.classList.remove('active'), 500);
    });
});
</script>
@endsection
