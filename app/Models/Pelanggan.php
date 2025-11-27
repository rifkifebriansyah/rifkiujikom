<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'PelangganID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'NamaPelanggan',
        'Alamat',
        'NomorTelefon',
    ];
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }
}
