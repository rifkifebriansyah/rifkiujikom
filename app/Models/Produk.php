<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'ProdukID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'NamaProduk',
        'Harga',
        'Stok',
    ];
     public function DetailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk');
    }
}
