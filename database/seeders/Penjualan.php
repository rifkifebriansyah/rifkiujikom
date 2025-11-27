<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Penjualan extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
             Penjualan::create([
            'product_name' => 'Produk A',
            'original_price' => 100000,
            'discount' => 10, // Diskon 10%
            'final_price' => 90000, // Harga setelah diskon
        ]);

        Penjualan::create([
            'product_name' => 'Produk B',
            'original_price' => 200000,
            'discount' => 15, // Diskon 15%
            'final_price' => 170000, // Harga setelah diskon
        ]);

        Penjualan::create([
            'product_name' => 'Produk C',
            'original_price' => 150000,
            'discount' => 20, // Diskon 20%
            'final_price' => 120000, // Harga setelah diskon
        ]);
    }
}
