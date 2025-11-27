@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h3 class="text-primary">Edit Penjualan</h3>
        </div>
    </div>
    <section class="content">
        <div class="container d-flex justify-content-center">
            <div class="card w-100 shadow" style="max-width: 900px; border-radius: 12px;">
                <div class="card-header bg-gradient-neon text-white">
                    <h4 class="mb-0"></h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <h5>Item Produk</h5>
                        <div id="items">
                            @foreach ($penjualan->items as $i => $item)
                            <div class="row mb-2">
                                <div class="col"><input type="text" name="items[{{ $i }}][nama_produk]" value="{{ $item->nama_produk }}" class="form-control"></div>
                                <div class="col"><input type="number" name="items[{{ $i }}][qty]" value="{{ $item->qty }}" class="form-control"></div>
                                <div class="col"><input type="number" name="items[{{ $i }}][harga]" value="{{ $item->harga }}" class="form-control"></div>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Tambah Item</button>
                        <div class="mt-3">
                            <label>Diskon (%)</label>
                            <input type="number" class="form-control" name="diskon_persen" value="{{ $penjualan->diskon_persen }}">
                        </div>
                        <button class="btn btn-success mt-4">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
let index = {{ count($penjualan->items) }};
function addItem() {
    let html = `
        <div class="row mb-2">
            <div class="col"><input type="text" name="items[${index}][nama_produk]" class="form-control"></div>
            <div class="col"><input type="number" name="items[${index}][qty]" class="form-control"></div>
            <div class="col"><input type="number" name="items[${index}][harga]" class="form-control"></div>
        </div>
    `;
    document.getElementById('items').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>
@endsection
