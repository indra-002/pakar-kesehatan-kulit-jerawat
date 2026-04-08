<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Konsultasi;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalGejala = Gejala::count();
        $totalPenyakit = Penyakit::count();
        $totalKonsultasi = Konsultasi::count();

        return view('admin.dashboard', compact('totalGejala', 'totalPenyakit', 'totalKonsultasi'));
    }
}
