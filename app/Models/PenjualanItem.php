<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PenjualanItem extends Model
{
    use HasFactory;
    protected $table = 'penjualan_items';
    protected $fillable = [
        'penjualan_id',
        'nama_produk',
        'qty',
        'harga',
        'total'
    ];
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
