@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h3 class="text-primary">Tambah Penjualan</h3>
        </div>
    </div>
    <section class="content">
        <div class="container d-flex justify-content-center">
            <div class ="card w-100 shadow" style="max-width: 900px; border-radius: 12px;">
                <div class="card-header bg-gradient-neon text-white">
                    <h4 class="mb-0">Form Penjualan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penjualan.store') }}" method="POST">
                        @csrf
                        <h5>Item Produk</h5>
                        <div id="items">
                            <div class="row mb-2">
                                <div class="col"><input type="text" name="items[0][nama_produk]" class="form-control" placeholder="Nama Produk"></div>
                                <div class="col"><input type="number" name="items[0][qty]" class="form-control" placeholder="Qty"></div>
                                <div class="col"><input type="number" name="items[0][harga]" class="form-control" placeholder="Harga"></div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Tambah Item</button>
                        <div class="mt-3">
                            <label>Diskon (%)</label>
                            <input type="number" class="form-control" name="diskon_persen" value="0">
                        </div>
                        <button class="btn btn-success mt-4">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
let index = 1;
function addItem() {
    let html = `
        <div class="row mb-2">
            <div class="col"><input type="text" name="items[${index}][nama_produk]" class="form-control" placeholder="Nama Produk"></div>
            <div class="col"><input type="number" name="items[${index}][qty]" class="form-control" placeholder="Qty"></div>
            <div class="col"><input type="number" name="items[${index}][harga]" class="form-control" placeholder="Harga"></div>
        </div>
    `;
    document.getElementById('items').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>
@endsection
