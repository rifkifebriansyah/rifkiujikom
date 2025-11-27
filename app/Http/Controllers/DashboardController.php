<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Penjualan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalPelanggan = Pelanggan::count();
        $totalPenjualan = Penjualan::count();
        $ratePenjualan = $totalProduk > 0 ? round(($totalPenjualan / $totalProduk) * 100, 2) : 0;

        return view('home.dashboard', compact(
            'totalProduk',
            'totalPelanggan',
            'totalPenjualan',
            'ratePenjualan'
        ));
    }
}
