@extends('layouts.admin')
@section('page-title', 'Tambah Gejala')

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-plus me-2"></i> Tambah Data Gejala</div>
    <div class="card-body">
        <form action="{{ route('admin.gejala.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode</label>
                <input type="text" class="form-control" name="kode" maxlength="10" required value="{{ old('kode') }}"
                    placeholder="Contoh: G49">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Gejala</label>
                <input type="text" class="form-control" name="nmgejala" maxlength="200" required value="{{ old('nmgejala') }}"
                    placeholder="Masukkan nama gejala">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.gejala.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
