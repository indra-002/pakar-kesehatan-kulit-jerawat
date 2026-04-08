@extends('layouts.admin')
@section('page-title', 'Edit Gejala')

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-edit me-2"></i> Edit Data Gejala</div>
    <div class="card-body">
        <form action="{{ route('admin.gejala.update', $gejala) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode</label>
                <input type="text" class="form-control" name="kode" maxlength="10" required value="{{ old('kode', $gejala->kode) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Gejala</label>
                <input type="text" class="form-control" name="nmgejala" maxlength="200" required value="{{ old('nmgejala', $gejala->nmgejala) }}">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.gejala.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
