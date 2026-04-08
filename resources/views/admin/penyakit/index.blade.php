@extends('layouts.admin')
@section('page-title', 'Data Hama & Penyakit')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-notes-medical me-2"></i> Data Jenis Jerawat</span>
        <a href="{{ route('admin.penyakit.create') }}" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="70">Kode</th>
                        <th width="200">Nama</th>
                        <th>Keterangan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penyakits as $i => $penyakit)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge bg-danger">{{ $penyakit->kode }}</span></td>
                        <td class="fw-semibold">{{ $penyakit->nmpenyakit }}</td>
                        <td><small>{{ Str::limit($penyakit->keterangan, 100) }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('admin.penyakit.edit', $penyakit) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.penyakit.destroy', $penyakit) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data penyakit</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
