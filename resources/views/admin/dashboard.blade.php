@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-gradient-1">
            <div class="stat-icon"><i class="fas fa-thermometer-half"></i></div>
            <div class="stat-number">{{ $totalGejala }}</div>
            <div class="stat-label">Total Gejala</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-gradient-2">
            <div class="stat-icon"><i class="fas fa-bug"></i></div>
            <div class="stat-number">{{ $totalPenyakit }}</div>
            <div class="stat-label">Total Jenis Jerawat</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-gradient-3">
            <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
            <div class="stat-number">{{ $totalKonsultasi }}</div>
            <div class="stat-label">Total Konsultasi</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-leaf me-2"></i> Selamat Datang di Admin Panel
    </div>
    <div class="card-body">
        <h4 class="fw-bold">Sistem Pakar Diagnosis Jenis Jerawat Pada Kulit Wajah</h4>
        <p class="text-muted">Untuk Rekomendasi Penanganan Dengan Metode Forward Chaining</p>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold"><i class="fas fa-list me-1"></i> Menu yang Tersedia:</h6>
                <ul>
                    <li><strong>Data Gejala</strong> — Kelola data gejala kulit wajah</li>
                    <li><strong>Jenis Jerawat</strong> — Kelola data jenis jerawat</li>
                    <li><strong>Basis Aturan</strong> — Kelola relasi aturan gejala-jerawat</li>
                    <li><strong>Data Konsultasi</strong> — Lihat riwayat konsultasi</li>
                    <li><strong>User</strong> — Kelola akun administrator</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold"><i class="fas fa-info-circle me-1"></i> Informasi:</h6>
                <p class="small text-muted">
                    Sistem ini menggunakan metode Forward Chaining untuk mencocokkan gejala
                    yang dimasukkan pengguna dengan basis aturan (knowledge base) untuk
                    menghasilkan diagnosis penyakit beserta persentase kecocokan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
