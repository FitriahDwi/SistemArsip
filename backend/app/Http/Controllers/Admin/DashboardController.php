<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPermohonan = Permohonan::count();

        return view('admin.dashboard', compact('totalPermohonan'));
    }
}
