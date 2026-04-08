@extends('layouts.app')

@section('title', 'Sistem Pakar Kesehatan')

@section('styles')
<style>
    /* ========== HERO ========== */
    .hero-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        position: relative;
        color: var(--dark);
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image: url('{{ asset("gambar/indraskincare.png") }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        opacity: 0.3;
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-title {
        font-family: 'Poppins', sans-serif;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .hero-desc {
        font-family: 'Open Sans', sans-serif;
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .btn-hero {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        padding: 12px 35px;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    /* ========== ALUR SECTION ========== */
    .section-alur {
        padding: 60px 0;
        background: #fff;
    }

    .section-title {
        font-weight: 700;
        font-size: 1.8rem;
        color: var(--dark);
        margin-bottom: 2rem;
    }

    .step-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        height: 100%;
        text-align: center;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .step-card img {
        width: 100%;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        object-fit: cover;
        height: 200px;
    }

    .step-card .card-body {
        padding: 1.2rem;
    }

    .step-card .card-title {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.8rem;
    }

    .step-card .card-text {
        font-size: 0.9rem;
        color: #555;
        line-height: 1.6;
    }

    /* ========== INFO SECTION ========== */
    .section-info {
        padding: 60px 0;
        background: var(--light);
    }

    .info-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        height: 100%;
        border-left: 4px solid #357589;
    }

    .info-card h5 {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.8rem;
    }

    .info-card p {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .hero-title { font-size: 1.8rem; }
        .hero-desc { font-size: 0.95rem; }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row">
            <div class="col-md-6 ms-auto text-justify fade-in">
                <h1 class="hero-title">Kenali Jenis Jerawatmu!</h1>
                <p class="hero-desc">
                    Website ini merupakan sistem informasi berbasis Web yang dirancang untuk
                    membantu pengguna mendiagnosis jenis jerawat pada kulit wajah.
                    Dengan memanfaatkan basis pengetahuan pakar, sistem akan menganalisis
                    gejala yang Anda alami melalui serangkaian pertanyaan.
                    Hasil akhirnya berupa diagnosis jenis jerawat serta rekomendasi penanganan yang tepat dan akurat.
                </p>
                <a class="btn btn-primary btn-hero" href="{{ route('konsultasi.index') }}">Konsultasi</a>
            </div>
        </div>
    </div>
</section>

<!-- Alur Section -->
<section class="section-alur" id="alur">
    <div class="container">
        <h2 class="section-title text-center">Alur Kerja Sistem Pakar Diagnosis Jerawat</h2>
        <div class="row g-4">
            <div class="col-md-4 fade-in delay-1">
                <div class="step-card">
                    <img src="{{ asset('gambar/login.png') }}" alt="Login">
                    <div class="card-body">
                        <h5 class="card-title">Login</h5>
                        <p class="card-text">Login hanya digunakan oleh admin yang sudah mempunyai akun saja, pengguna tidak bisa melakukan login</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 fade-in delay-2">
                <div class="step-card">
                    <img src="{{ asset('gambar/konsultasi.png') }}" alt="Konsultasi">
                    <div class="card-body">
                        <h5 class="card-title">Konsultasi</h5>
                        <p class="card-text">Pada tahap ini, pengguna akan menjawab serangkaian pertanyaan sistem pakar terkait kondisi kulit wajah dan gejala jerawat yang sedang dialami.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 fade-in delay-3">
                <div class="step-card">
                    <img src="{{ asset('gambar/solusi.png') }}" alt="Hasil dan Solusi">
                    <div class="card-body">
                        <h5 class="card-title">Hasil dan Solusi</h5>
                        <p class="card-text">Tahap ini merupakan tahap akhir dimana setelah melaksanakan konsultasi gejala pengguna akan diberikan hasil konsultasi berupa jenis jerawat yang teridentifikasi, rekomendasi perawatan dan solusinya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="section-info">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 fade-in delay-1">
                <div class="info-card">
                    <h5><i class="fas fa-cogs me-2" style="color:#357589;"></i>Metode Forward Chaining</h5>
                    <p>
                        Sistem ini menggunakan metode Forward Chaining (pelacakan maju) dimana
                        proses inferensi dimulai dari fakta-fakta (gejala) yang diketahui,
                        kemudian dicocokkan dengan aturan basis pengetahuan untuk menghasilkan
                        kesimpulan diagnosis jenis jerawat.
                    </p>
                </div>
            </div>
            <div class="col-md-6 fade-in delay-2">
                <div class="info-card">
                    <h5><i class="fas fa-database me-2" style="color:#357589;"></i>Basis Pengetahuan Pakar</h5>
                    <p>
                        Sistem dilengkapi dengan basis data gejala dan jenis jerawat
                        beserta keterangan detail dan solusi penanganan yang direkomendasikan
                        oleh para pakar dermatologi untuk rekomendasi penanganan yang tepat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
