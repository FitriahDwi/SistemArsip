<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $table = 'berkas';

    protected $fillable = [
        'nomor_permohonan',
        'tanggal_terima',
        'keterangan'
    ];
}
