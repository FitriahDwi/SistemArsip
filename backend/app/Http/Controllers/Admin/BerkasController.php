<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berkas;

class BerkasController extends Controller
{
    public function index()
    {
        $berkas = Berkas::latest()->get();
        return view('admin.terima-berkas', compact('berkas'));
    }
}
