<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $Fillable = [
        'nama_barang',
        'harga',
        'stok',
        'id_jenis'
    ];
}