@extends('layouts.admin')
@section('page-title', 'Data Konsultasi')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-clipboard-list me-2"></i> Data Konsultasi
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Tanggal</th>
                        <th>Nama Pengguna</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konsultasis as $i => $k)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $k->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $k->nama_pengguna }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.konsultasi.show', $k) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.konsultasi.destroy', $k) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data konsultasi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
