<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konsultasi;
use App\Models\DetailKonsultasi;
use App\Models\DetailPenyakit;

class KonsultasiAdminController extends Controller
{
    public function index()
    {
        $konsultasis = Konsultasi::orderByDesc('tanggal')->get();
        return view('admin.konsultasi.index', compact('konsultasis'));
    }

    public function show(Konsultasi $konsultasi)
    {
        $konsultasi->load('detailKonsultasis.gejala', 'detailPenyakits.penyakit');

        $hasilPenyakit = $konsultasi->detailPenyakits->sortByDesc('persentase');
        $gejalaDipilih = $konsultasi->detailKonsultasis;

        return view('admin.konsultasi.show', compact('konsultasi', 'hasilPenyakit', 'gejalaDipilih'));
    }

    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete();
        return redirect()->route('admin.konsultasi.index')->with('success', 'Data konsultasi berhasil dihapus!');
    }
}
