<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::all();
        return view('admin.manajemen-lokasi', compact('lokasi'));
    }

    public function create()
    {
        return view('admin.tambah-lokasi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lemari' => 'required',
            'loker' => 'required',
            'slot' => 'required',
        ]);

        Lokasi::create($request->all());

        return redirect()->route('admin.manajemen-lokasi')
            ->with('success', 'Lokasi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return view('admin.edit-lokasi', compact('lokasi'));
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $lokasi->update($request->all());

        return redirect()->route('admin.manajemen-lokasi')
            ->with('success', 'Lokasi berhasil diperbarui');
    }
}
