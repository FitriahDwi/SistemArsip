<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_berkas',
        'nomor_berkas',
        'jenis_berkas',
        'tanggal_berkas',
        'file_path',
        'status',
        'user_id',
    ];

    // Relasi: satu berkas milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
