<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'id_jenis',
        'harga',
        'stok'
    ];
    
    public function jenis()
    {
        
        return $this->belongsTo(jenis::class, 'id_jenis', 'id_jenis');
        }
}