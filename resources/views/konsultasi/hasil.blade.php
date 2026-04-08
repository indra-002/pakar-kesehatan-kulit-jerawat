@extends('layouts.app')

@section('title', 'Hasil Konsultasi - Sistem Pakar Kesehatan')

@section('styles')
<style>
    .hasil-section {
        padding: 40px 0 80px;
        min-height: 80vh;
        background: linear-gradient(180deg, #f0fdfa 0%, #fff 50%);
    }

    .hasil-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .hasil-header {
        background: var(--gradient-primary);
        padding: 1.5rem 2rem;
        color: #fff;
    }

    .hasil-body {
        padding: 2rem;
    }

    .penyakit-card {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s;
    }

    .penyakit-card:hover {
        border-color: var(--primary-light);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .penyakit-card.top-result {
        border-color: var(--primary);
        background: linear-gradient(135deg, #f0fdfa, #fff);
    }

    .persen-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        font-weight: 700;
        font-size: 1rem;
        color: #fff;
    }

    .persen-high { background: linear-gradient(135deg, #059669, #10b981); }
    .persen-medium { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .persen-low { background: linear-gradient(135deg, #ef4444, #f87171); }

    .badge-gejala {
        background: #f0fdfa;
        color: var(--primary);
        border: 1px solid #d1fae5;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .info-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 0.8rem;
    }

    .info-row .label {
        font-weight: 600;
        min-width: 120px;
        color: var(--dark);
    }

    .solusi-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 1rem;
        margin-top: 0.8rem;
    }

    .solusi-box h6 {
        color: #b45309;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<section class="hasil-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Info Konsultasi -->
                <div class="hasil-card fade-in">
                    <div class="hasil-header">
                        <h3><i class="fas fa-file-medical-alt me-2"></i> Hasil Konsultasi</h3>
                    </div>
                    <div class="hasil-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="label"><i class="fas fa-user me-1"></i> Nama:</span>
                                    <span>{{ $konsultasi->nama_pengguna }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="label"><i class="fas fa-calendar me-1"></i> Tanggal:</span>
                                    <span>{{ $konsultasi->tanggal->format('d F Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-check-circle text-primary me-1"></i> Gejala yang Dipilih:
                        </h5>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @forelse($gejalaDipilih as $detail)
                                <span class="badge-gejala">
                                    <i class="fas fa-check me-1"></i>
                                    {{ $detail->gejala->nmgejala }}
                                </span>
                            @empty
                                <p class="text-muted">Tidak ada gejala yang dipilih.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Hasil Diagnosis -->
                <h4 class="fw-bold mb-3 fade-in delay-1">
                    <i class="fas fa-bug text-danger me-1"></i>
                    Hama & Penyakit yang Teridentifikasi
                </h4>

                @forelse($hasilPenyakit as $index => $hasil)
                    <div class="penyakit-card {{ $index === 0 ? 'top-result' : '' }} fade-in delay-{{ $index + 2 }}">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="persen-badge {{ $hasil->persentase >= 60 ? 'persen-high' : ($hasil->persentase >= 30 ? 'persen-medium' : 'persen-low') }}">
                                {{ number_format($hasil->persentase, 0) }}%
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1">
                                    {{ $hasil->penyakit->nmpenyakit }}
                                    <span class="badge bg-secondary ms-2" style="font-size: 0.7rem;">{{ $hasil->penyakit->kode }}</span>
                                </h5>
                                <p class="text-muted mb-2" style="font-size: 0.9rem;">
                                    {{ $hasil->penyakit->keterangan }}
                                </p>
                                <div class="solusi-box">
                                    <h6><i class="fas fa-lightbulb me-1"></i> Solusi Penanganan:</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #78350f;">
                                        {{ $hasil->penyakit->solusi }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ditemukan penyakit yang cocok dengan gejala yang dipilih. Silakan coba konsultasi ulang.
                    </div>
                @endforelse

                <div class="text-center mt-4 fade-in delay-4">
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-primary me-2">
                        <i class="fas fa-redo me-1"></i> Konsultasi Ulang
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
