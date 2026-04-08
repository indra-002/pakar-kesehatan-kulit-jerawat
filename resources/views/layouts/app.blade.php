<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Pakar Diagnosis Jenis Jerawat Pada Kulit Wajah Untuk Rekomendasi Penanganan Dengan Metode Forward Chaining">
    <title>@yield('title', 'Sistem Pakar Kesehatan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #357589;
            --primary-dark: #216f7b;
            --primary-light: #4a9cb3;
            --accent: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
            --gradient-primary: linear-gradient(135deg, #216f7b 0%, #357589 50%, #4a9cb3 100%);
            --gradient-hero: linear-gradient(135deg, rgba(33, 111, 123, 0.92) 0%, rgba(53, 117, 137, 0.85) 100%);
            --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.12);
            --shadow-strong: 0 15px 50px rgba(0, 0, 0, 0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            overflow-x: hidden;
            position: relative;
        }

        /* ========== NAVBAR ========== */
        .navbar-custom {
            background-color: #357589;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
            position: relative; /* ensure above body::before */
            z-index: 10;
        }

        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.95) !important;
            font-weight: 600;
            font-size: 0.95rem;
            margin: 0 5px;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.15);
            transform: translateY(-1px);
        }

        .btn-nav-cta {
            background: var(--accent) !important;
            color: var(--dark) !important;
            font-weight: 600 !important;
            border-radius: 25px !important;
            padding: 8px 24px !important;
        }

        .btn-nav-cta:hover {
            background: #d97706 !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.4);
        }

        /* ========== FOOTER ========== */
        .footer {
            background: var(--dark);
            color: rgba(255,255,255,0.7);
            padding: 2rem 0;
            margin-top: 4rem;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .footer a {
            color: var(--primary-light);
            text-decoration: none;
        }

        /* ========== ANIMATIONS ========== */
        .fade-in {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        @media (max-width: 768px) {
            .navbar-custom .navbar-brand { font-size: 1.1rem; }
        }

        @yield('styles')
    </style>
    @yield('head')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                KESEHATAN
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            HOME
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-nav-cta ms-2" href="{{ route('konsultasi.index') }}">
                            Konsultasi
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="nav-link" href="{{ route('login') }}">
                            LOGIN
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-1">
                <strong>Sistem Pakar Diagnosis Jenis Jerawat Pada Kulit Wajah</strong>
            </p>
            <p class="mb-0 small">Metode Forward Chaining &copy; {{ date('Y') }}</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
