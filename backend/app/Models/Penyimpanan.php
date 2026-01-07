<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyimpanan extends Model
{
    protected $table = 'penyimpanan';

    protected $fillable = [
        'berkas_id',
        'lokasi_id',
        'tanggal_simpan'
    ];
}
