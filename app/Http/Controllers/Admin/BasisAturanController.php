<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BasisAturan;
use App\Models\DetailBasisAturan;
use App\Models\Gejala;
use App\Models\Penyakit;

class BasisAturanController extends Controller
{
    public function index()
    {
        $aturans = BasisAturan::with('penyakit')->get()->sortBy(function ($aturan) {
            return $aturan->penyakit->kode ?? '';
        });
        return view('admin.aturan.index', compact('aturans'));
    }

    public function create()
    {
        $penyakits = Penyakit::orderBy('nmpenyakit', 'ASC')->get();
        $gejalas = Gejala::orderBy('kode', 'ASC')->get();
        return view('admin.aturan.create', compact('penyakits', 'gejalas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyakit_id' => 'required|exists:penyakits,id',
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id',
        ]);

        // Check if rule for this disease already exists
        $existing = BasisAturan::where('penyakit_id', $request->penyakit_id)->first();
        if ($existing) {
            return back()->with('error', 'Data aturan untuk penyakit ini sudah ada!')->withInput();
        }

        $basisAturan = BasisAturan::create([
            'penyakit_id' => $request->penyakit_id,
        ]);

        foreach ($request->gejala_ids as $gejalaId) {
            DetailBasisAturan::create([
                'basis_aturan_id' => $basisAturan->id,
                'gejala_id' => $gejalaId,
            ]);
        }

        return redirect()->route('admin.aturan.index')->with('success', 'Basis aturan berhasil ditambahkan!');
    }

    public function show(BasisAturan $aturan)
    {
        $aturan->load('penyakit', 'details.gejala');
        return view('admin.aturan.show', compact('aturan'));
    }

    public function edit(BasisAturan $aturan)
    {
        $aturan->load('details');
        $penyakits = Penyakit::orderBy('nmpenyakit', 'ASC')->get();
        $gejalas = Gejala::orderBy('kode', 'ASC')->get();
        $selectedGejalas = $aturan->details->pluck('gejala_id')->toArray();
        return view('admin.aturan.edit', compact('aturan', 'penyakits', 'gejalas', 'selectedGejalas'));
    }

    public function update(Request $request, BasisAturan $aturan)
    {
        $request->validate([
            'penyakit_id' => 'required|exists:penyakits,id',
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id',
        ]);

        $aturan->update(['penyakit_id' => $request->penyakit_id]);

        // Delete old details and create new ones
        $aturan->details()->delete();
        foreach ($request->gejala_ids as $gejalaId) {
            DetailBasisAturan::create([
                'basis_aturan_id' => $aturan->id,
                'gejala_id' => $gejalaId,
            ]);
        }

        return redirect()->route('admin.aturan.index')->with('success', 'Basis aturan berhasil diperbarui!');
    }

    public function destroy(BasisAturan $aturan)
    {
        $aturan->delete();
        return redirect()->route('admin.aturan.index')->with('success', 'Basis aturan berhasil dihapus!');
    }
}
