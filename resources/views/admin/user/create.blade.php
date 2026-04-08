@extends('layouts.admin')
@section('page-title', 'Tambah User')

@section('content')
<div class="card">
    <div class="card-header"><i class="fas fa-plus me-2"></i> Tambah User Baru</div>
    <div class="card-body">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" class="form-control" name="username" maxlength="25" required value="{{ old('username') }}"
                    placeholder="Masukkan username">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" name="password" minlength="4" required placeholder="Minimal 4 karakter">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" class="form-control" name="password_confirmation" required placeholder="Ulangi password">
            </div>
            <input type="hidden" name="role" value="Admin">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
