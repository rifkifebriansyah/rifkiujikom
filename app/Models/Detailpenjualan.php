<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;
    protected $table = 'detailpenjualan';
    protected $primaryKey = 'DetailPenjualanID';
    protected $fillable = [
        'DetailID', 'PenjualanID', 'ProdukID', 'JumlahProduk', 'Subtotal'
    ];
        public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
