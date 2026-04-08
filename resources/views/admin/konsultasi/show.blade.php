@extends('layouts.admin')
@section('page-title', 'Detail Konsultasi')

@section('content')
<div class="card mb-4">
    <div class="card-header"><i class="fas fa-eye me-2"></i> Detail Konsultasi</div>
    <div class="card-body">
        <p><strong>Nama Pengguna:</strong> {{ $konsultasi->nama_pengguna }}</p>
        <p><strong>Tanggal:</strong> {{ $konsultasi->tanggal->format('d F Y') }}</p>

        <h6 class="fw-bold mt-3"><i class="fas fa-check-circle text-primary me-1"></i> Gejala yang Dipilih:</h6>
        <ul>
            @foreach($gejalaDipilih as $d)
                <li>{{ $d->gejala->kode ?? '' }} — {{ $d->gejala->nmgejala ?? '-' }}</li>
            @endforeach
        </ul>

        <h6 class="fw-bold mt-3"><i class="fas fa-bug text-danger me-1"></i> Hasil Diagnosis:</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penyakit</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasilPenyakit as $i => $h)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $h->penyakit->nmpenyakit ?? '-' }}</td>
                        <td>
                            <div class="progress" style="height: 22px;">
                                <div class="progress-bar {{ $h->persentase >= 60 ? 'bg-success' : ($h->persentase >= 30 ? 'bg-warning' : 'bg-danger') }}"
                                    style="width: {{ $h->persentase }}%">{{ number_format($h->persentase, 0) }}%</div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('admin.konsultasi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
</div>
@endsection
