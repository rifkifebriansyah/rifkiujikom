@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container d-flex justify-content-center">
            <div class="card w-100" style="max-width: 600px;">
                <div class="card-header">
                    <h3 class="card-title">Edit Produk</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.update', $produk->ProdukID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="NamaProduk" class="form-control" value="{{ old('NamaProduk', $produk->NamaProduk) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Harga</label>
                            <input type="number" name="Harga" step="0.01" class="form-control" value="{{ old('Harga', $produk->Harga) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Stok</label>
                            <input type="text" name="Stok" class="form-control" value="{{ old('Stok', $produk->Stok) }}" required>
                        </div>
                            <div class="form-group mb-3">
                            <label>Foto Produk</label>
                            <input type="file" name="Foto" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
