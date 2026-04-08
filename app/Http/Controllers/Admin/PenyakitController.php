<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penyakit;

class PenyakitController extends Controller
{
    public function index()
    {
        $penyakits = Penyakit::orderBy('kode', 'ASC')->get();
        return view('admin.penyakit.index', compact('penyakits'));
    }

    public function create()
    {
        return view('admin.penyakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:penyakits,kode',
            'nmpenyakit' => 'required|string|max:50|unique:penyakits,nmpenyakit',
            'keterangan' => 'required|string',
            'solusi' => 'required|string',
        ]);

        Penyakit::create($request->only('kode', 'nmpenyakit', 'keterangan', 'solusi'));
        return redirect()->route('admin.penyakit.index')->with('success', 'Data penyakit berhasil ditambahkan!');
    }

    public function edit(Penyakit $penyakit)
    {
        return view('admin.penyakit.edit', compact('penyakit'));
    }

    public function update(Request $request, Penyakit $penyakit)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:penyakits,kode,' . $penyakit->id,
            'nmpenyakit' => 'required|string|max:50|unique:penyakits,nmpenyakit,' . $penyakit->id,
            'keterangan' => 'required|string',
            'solusi' => 'required|string',
        ]);

        $penyakit->update($request->only('kode', 'nmpenyakit', 'keterangan', 'solusi'));
        return redirect()->route('admin.penyakit.index')->with('success', 'Data penyakit berhasil diperbarui!');
    }

    public function destroy(Penyakit $penyakit)
    {
        $penyakit->delete();
        return redirect()->route('admin.penyakit.index')->with('success', 'Data penyakit berhasil dihapus!');
    }
}
