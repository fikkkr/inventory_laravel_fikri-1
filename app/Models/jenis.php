<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jenis extends Model
{
    
    protected $primaryKey = 'id_jenis';
    protected $fillable = [
        'nama_jenis'
    ];
}
