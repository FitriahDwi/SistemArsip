<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $table = 'permohonan';

    protected $fillable = [
        'nomor_permohonan',
        'nomor_paspor',
        'nama_pemohon',
        'tanggal_lahir',
        'alur',
        'status',
        'keterangan'
    ];
}
