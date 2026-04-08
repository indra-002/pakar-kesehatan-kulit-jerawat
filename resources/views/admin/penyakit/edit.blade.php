@extends('layouts.admin')
@section('page-title', 'Edit Hama & Penyakit')

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i> Edit Data Hama & Penyakit</div>
    <div class="card-body">
        <form action="{{ route('admin.penyakit.update', $penyakit) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode</label>
                <input type="text" class="form-control" name="kode" maxlength="10" required value="{{ old('kode', $penyakit->kode) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Hama & Penyakit</label>
                <input type="text" class="form-control" name="nmpenyakit" maxlength="50" required value="{{ old('nmpenyakit', $penyakit->nmpenyakit) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea class="form-control" name="keterangan" rows="4" required>{{ old('keterangan', $penyakit->keterangan) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Solusi</label>
                <textarea class="form-control" name="solusi" rows="4" required>{{ old('solusi', $penyakit->solusi) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.penyakit.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
