<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'nama_admin',
        'username',
        'password',
        'email',
    ];

     public function Admin()
    {
        return $this->hasMany(Admin::class, 'id_admin' , 'id');
    }
}
