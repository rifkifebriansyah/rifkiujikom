<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Tentukan kolom primary key yang digunakan di tabel
    protected $primaryKey = 'id_transaksi';

    // Tentukan jika kolom primary key bukan auto-increment
    public $incrementing = false;  // Hanya jika id_transaksi bukan integer auto-increment

    // Tentukan tipe data primary key
    protected $keyType = 'string';  // Misalnya jika id_transaksi berupa string seperti 'TRX20251107-M5SSKZ'

    // Kolom-kolom yang bisa diisi
    protected $fillable = [
        'id_transaksi',
        'id_admin',
        'tgl_transaksi',
        'total_harga',
    ];

    // Relasi dengan model Admin
    public function Admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id');
    }
    public function Transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_transaksi', 'id');
    }

}
