<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonan = [];

        try {
            $response = Http::get('http://API_INTERNAL/permohonan');

            if ($response->ok()) {
                $permohonan = $response->json();
            }
        } catch (\Exception $e) {
            $permohonan = [];
        }

        return view('admin.cek-permohonan', compact('permohonan'));
    }
}

