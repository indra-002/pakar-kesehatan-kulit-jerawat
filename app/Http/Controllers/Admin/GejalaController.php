<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gejala;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode', 'ASC')->get();
        return view('admin.gejala.index', compact('gejalas'));
    }

    public function create()
    {
        return view('admin.gejala.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:gejalas,kode',
            'nmgejala' => 'required|string|max:200|unique:gejalas,nmgejala',
        ]);

        Gejala::create($request->only('kode', 'nmgejala'));
        return redirect()->route('admin.gejala.index')->with('success', 'Data gejala berhasil ditambahkan!');
    }

    public function edit(Gejala $gejala)
    {
        return view('admin.gejala.edit', compact('gejala'));
    }

    public function update(Request $request, Gejala $gejala)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:gejalas,kode,' . $gejala->id,
            'nmgejala' => 'required|string|max:200|unique:gejalas,nmgejala,' . $gejala->id,
        ]);

        $gejala->update($request->only('kode', 'nmgejala'));
        return redirect()->route('admin.gejala.index')->with('success', 'Data gejala berhasil diperbarui!');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->delete();
        return redirect()->route('admin.gejala.index')->with('success', 'Data gejala berhasil dihapus!');
    }
}
