<?php

namespace App\Http\Controllers;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use Illuminate\Http\Request;
class PenjualanController extends Controller
{
    public function index()
    {
        $data = Penjualan::latest()->get();
        return view('penjualan.index', compact('data'));
    }
    public function create()
    {
        return view('penjualan.create');
    }
    public function store(Request $request)
    {
        $subtotal = collect($request->items)->sum(function($item) {
            return $item['qty'] * $item['harga'];
        });

        $diskon = ($subtotal * $request->diskon_persen) / 100;
        $total = $subtotal - $diskon;
        $penjualan = Penjualan::create([
            'kode_transaksi' => 'TRX-' . time(),
            'tanggal' => now(),
            'subtotal' => $subtotal,
            'diskon_persen' => $request->diskon_persen,
            'total' => $total,
        ]);
        foreach ($request->items as $item) {
            PenjualanItem::create([
                'penjualan_id' => $penjualan->id,
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga' => $item['harga'],
                'total' => $item['qty'] * $item['harga']
            ]);
        }
        return redirect()->route('penjualan.index')->with('success','Data berhasil disimpan!');
    }
    public function edit($id)
    {
        $penjualan = Penjualan::with('items')->findOrFail($id);
        return view('penjualan.edit', compact('penjualan'));
    }
    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $subtotal = collect($request->items)->sum(function($item) {
            return $item['qty'] * $item['harga'];
        });
        $diskon = ($subtotal * $request->diskon_persen) / 100;
        $total = $subtotal - $diskon;
        $penjualan->update([
            'subtotal' => $subtotal,
            'diskon_persen' => $request->diskon_persen,
            'total' => $total,
        ]);
        $penjualan->items()->delete();
        foreach ($request->items as $item) {
            PenjualanItem::create([
                'penjualan_id' => $penjualan->id,
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga' => $item['harga'],
                'total' => $item['qty'] * $item['harga']
            ]);
        }
        return redirect()->route('penjualan.index')->with('success','Data berhasil diperbarui!');
    }
    public function print($id)
    {
        $penjualan = Penjualan::with('items')->findOrFail($id);
        return view('penjualan.print', compact('penjualan'));
    }
}
