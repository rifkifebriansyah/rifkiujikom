@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-primary">Produk</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Produk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container d-flex justify-content-center"> <!-- center container -->

            <div class="card w-100 shadow" style="max-width: 900px; border-radius: 12px;">
                <div class="card-header d-flex justify-content-between align-items-center bg-gradient-neon text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h3 class="card-title mb-0">Daftar Produk</h3>
                    <a href="{{ route('produk.create') }}" class="btn btn-light btn-sm text-primary fw-bold shadow-sm">Tambah Produk</a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-center mb-0">
                            <thead class="table-info">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th style="width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produks as $produk)
                                    <tr>
                                        <td>{{ $produk->ProdukID }}</td>
                                        <td>{{ $produk->NamaProduk }}</td>
                                        <td>{{ number_format($produk->Harga, 2, ',', '.') }}</td>
                                        <td>{{ $produk->Stok }}</td>
                                        <td>
                                            <a href="{{ route('produk.edit', $produk->ProdukID) }}" class="btn btn-warning btn-sm shadow-sm">Edit</a>

                                            <form action="{{ route('produk.destroy', $produk->ProdukID) }}"
                                                  method="POST"
                                                  style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm shadow-sm"
                                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- /.table-responsive -->
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->

        </div> <!-- /.container -->
    </section>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #b3e5fc;
    }

    .bg-gradient-neon {
        background: linear-gradient(90deg, #00f0ff 0%, #0077ff 100%);
    }

    .btn-light.text-primary:hover {
        background-color: #e0f7ff;
    }

    .table-info th {
        background-color: #4fc3f7;
        color: white;
    }
</style>
@endsection
