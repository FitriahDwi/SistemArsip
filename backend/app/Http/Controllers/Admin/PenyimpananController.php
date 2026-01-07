<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyimpanan;

class PenyimpananController extends Controller
{
    public function index()
    {
        $data = Penyimpanan::with(['berkas', 'lokasi'])->get();
        return view('admin.penyimpanan-berkas', compact('data'));
    }
}
