@extends('layouts.admin')
@section('page-title', 'Data Basis Aturan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-project-diagram me-2"></i> Data Basis Aturan</span>
        <a href="{{ route('admin.aturan.create') }}" class="btn btn-sm btn-light">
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
                        <th>Nama Hama & Penyakit</th>
                        <th>Keterangan</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aturans as $i => $aturan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-info">{{ $aturan->penyakit->kode ?? '-' }}</span></td>
                        <td class="fw-semibold">{{ $aturan->penyakit->nmpenyakit ?? '-' }}</td>
                        <td><small>{{ Str::limit($aturan->penyakit->keterangan ?? '', 80) }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('admin.aturan.show', $aturan) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-list"></i>
                            </a>
                            <a href="{{ route('admin.aturan.edit', $aturan) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.aturan.destroy', $aturan) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data basis aturan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
