@extends('layouts.admin')
@section('page-title', 'Detail Basis Aturan')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i> Detail Basis Aturan — {{ $aturan->penyakit->nmpenyakit ?? '-' }}
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <p><strong>Kode:</strong> {{ $aturan->penyakit->kode ?? '-' }}</p>
                <p><strong>Nama:</strong> {{ $aturan->penyakit->nmpenyakit ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Keterangan:</strong></p>
                <p class="small text-muted">{{ $aturan->penyakit->keterangan ?? '-' }}</p>
            </div>
        </div>

        <h6 class="fw-bold"><i class="fas fa-thermometer-half me-1"></i> Gejala Terkait:</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="70">Kode</th>
                        <th>Nama Gejala</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aturan->details as $i => $detail)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge bg-primary">{{ $detail->gejala->kode }}</span></td>
                        <td>{{ $detail->gejala->nmgejala }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted">Tidak ada gejala terkait</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('admin.aturan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
</div>
@endsection
