@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Edit Detail Penjualan</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('detailpenjualan.update', $detail->DetailPenjualanID) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>DetailID</label>
            <input type="text" name="DetailID" class="form-control" value="{{ old('DetailID', $detail->DetailID) }}" required>
        </div>
        <div class="form-group">
            <label>PenjualanID</label>
            <input type="text" name="PenjualanID" class="form-control" value="{{ old('PenjualanID', $detail->PenjualanID) }}" required>
        </div>
        <div class="form-group">
            <label>ProdukID</label>
            <input type="text" name="ProdukID" class="form-control" value="{{ old('ProdukID', $detail->ProdukID) }}" required>
        </div>
        <div class="form-group">
            <label>Jumlah Produk</label>
            <input type="number" name="JumlahProduk" class="form-control" value="{{ old('JumlahProduk', $detail->JumlahProduk) }}" required>
        </div>
        <div class="form-group">
            <label>Subtotal</label>
            <input type="number" step="0.01" name="Subtotal" class="form-control" value="{{ old('Subtotal', $detail->Subtotal) }}" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
