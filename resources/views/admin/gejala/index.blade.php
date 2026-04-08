@extends('layouts.admin')
@section('page-title', 'Data Gejala')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-thermometer-half me-2"></i> Data Gejala</span>
        <a href="{{ route('admin.gejala.create') }}" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th width="80">Kode</th>
                        <th>Nama Gejala</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gejalas as $i => $gejala)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge bg-primary">{{ $gejala->kode }}</span></td>
                        <td>{{ $gejala->nmgejala }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.gejala.edit', $gejala) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.gejala.destroy', $gejala) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data gejala</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
