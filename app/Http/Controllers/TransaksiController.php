<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi.
     */
    public function index()
    {
        $transaksi = Transaksi::all();
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Tampilkan form untuk menambahkan transaksi baru.
     */
    public function create()
    {
        $admin = Admin::all();
        $transaksi = Transaksi::all();
        return view('transaksi.create', compact('admin','transaksi'));
    }

    /**
     * Simpan transaksi baru ke database.
     */
    public function store(Request $request)
{
    // Validasi input dari form
    $request->validate([
        'tgl_transaksi' => 'required',
        'total_harga' => 'required|numeric'
    ]);

    // Generate id_transaksi unik
    do {
        $id_transaksi = 'TRX' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    } while (DB::table('transaksis')->where('id_transaksi', $id_transaksi)->exists());

    // Simpan transaksi baru ke database
    Transaksi::create([
        'id_transaksi' => $id_transaksi,
        'id_admin' => 1, // Misalnya id_admin default
        'tgl_transaksi' => $request->tgl_transaksi,
        'total_harga' => $request->total_harga
    ]);

    // Redirect dengan pesan sukses
    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambah');
}


    public function show(string $id)
    {
        // Method ini belum digunakan, kamu bisa implementasikan sesuai kebutuhan
    }

    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_transaksi' => 'required',
            'id_admin' => 'required',
            'tgl_transaksi' => 'required|numeric',
            'total_harga' => 'required|numeric'
        ]);



        // Temukan transaksi berdasarkan ID yang ada
        $transaksi = Transaksi::find($id);

        if ($transaksi) {
            $transaksi->update([  // Gunakan update, bukan create
                'id_transaksi' => $request->id_transaksi,
                'id_admin' => $request->id_admin,
                'tgl_transaksi' => $request->tgl_transaksi,
                'total_harga' => $request->total_harga
            ]);
        }

        return redirect()->route('transaksi.index')->with('succes', 'Transaksi berhasil diperbarui');
    }

   public function destroy(string $id)
{
    // Mencari transaksi berdasarkan 'id_transaksi'
    $transaksi = Transaksi::where('id_transaksi', $id)->firstOrFail();

    // Menghapus transaksi
    $transaksi->delete();

    // Mengarahkan kembali ke halaman daftar transaksi dengan pesan sukses
    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
}


}
