@extends('layouts.master')
@section('content')
<div class="row page-titles">
    <div class="col-md-6 col-8 align-self-center">
        <h3 class="text-themecolor m-b-0 m-t-0">Tambah Transaksi</h3>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
            <li class="breadcrumb-item active">Transaksi</li>
        </ol>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="tgl_transaksi" class="form-label">Tgl Transaksi</label>
                        <input type="date" class="form-control" name="tgl_transaksi" id="tgl_transaksi" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga</label>
                        <input type="number" class="form-control" name="total_harga" id="total_harga" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a class="btn btn-warning" href="{{ route('transaksi.index') }}">Kembali Transaksi</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
