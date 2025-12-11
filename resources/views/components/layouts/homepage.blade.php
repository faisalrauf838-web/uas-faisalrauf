<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Soft Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.06) 0%, transparent 50%);
            z-index: 0;
            pointer-events: none;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 600;
            color: #5a67d8;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: #764ba2;
            transform: translateY(-2px);
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.25);
        }

        .logo-icon i {
            color: white;
            font-size: 1.2rem;
        }

        .nav-link {
            color: #4a5568 !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link i {
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .nav-link:hover {
            color: #667eea !important;
        }

        .nav-link:hover i {
            opacity: 1;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: translateX(-50%);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 70%;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 500;
            padding: 0.6rem 1.8rem;
            border-radius: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 75vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 4rem 1rem 2rem;
            z-index: 1;
        }

        .hero-content {
            max-width: 900px;
        }

        .hero-logo-container {
            width: 140px;
            height: 140px;
            margin: 0 auto 2rem;
        }

        .hero-logo {
            width: 140px;
            height: 140px;
            background: white;
            border-radius: 50%;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .hero-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.8s ease;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 400;
            opacity: 0.95;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-badges {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.6rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .hero-badge:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .hero-badge i {
            font-size: 1.1rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stats Section */
        .stats-section {
            position: relative;
            z-index: 1;
            margin-top: -2rem;
            padding: 0 1rem 3rem;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #718096;
            font-size: 0.95rem;
        }

        /* Main Content */
        main {
            position: relative;
            z-index: 1;
            min-height: 30vh;
        }

        /* Footer */
        footer {
            position: relative;
            background: white;
            color: #4a5568;
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
            z-index: 1;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.05);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .footer-section p, .footer-section a {
            color: #718096;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .footer-section a:hover {
            color: #667eea;
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .social-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
        }

        .social-icon:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
            color: #a0aec0;
            font-size: 0.9rem;
        }

        .footer-bottom i.fa-heart {
            color: #f56565;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-badges {
                flex-direction: column;
                align-items: center;
            }

            .stats-section {
                padding: 0 0.5rem 2rem;
            }

            .stats-number {
                font-size: 1.8rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #667eea, #764ba2);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #5a67d8, #6b4695);
        }
    </style>
</head>

<body>
    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                SMK Negeri 7 Jakarta
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="/"><i class="fas fa-home me-2"></i>Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/biodata"><i class="fas fa-user me-2"></i>Biodata</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sejarah"><i class="fas fa-book me-2"></i>Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact"><i class="fas fa-envelope me-2"></i>Kontak</a></li>
                </ul>

                <a href="/login" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-content">
            <div class="hero-logo-container">
                <div class="hero-logo">
                    <img src="{{ asset('logo-sekolah.png') }}" alt="Logo Sekolah">
                </div>
            </div>
            <h1 class="hero-title">SMK Negeri 7 Jakarta</h1>
            <p class="hero-subtitle">Membentuk Generasi Unggul, Berkarakter, dan Siap Menghadapi Masa Depan</p>
            <div class="hero-badges">
                <div class="hero-badge">
                    <i class="fas fa-trophy"></i>
                    Terakreditasi A
                </div>
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    Sekolah Unggulan
                </div>
                <div class="hero-badge">
                    <i class="fas fa-certificate"></i>
                    ISO 9001:2015
                </div>
            </div>
        </div>
    </section>

    {{-- STATS SECTION --}}
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-icon"><i class="fas fa-users"></i></div>
                        <div class="stats-number">1200+</div>
                        <div class="stats-label">Siswa Aktif</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <div class="stats-number">85+</div>
                        <div class="stats-label">Tenaga Pendidik</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-icon"><i class="fas fa-trophy"></i></div>
                        <div class="stats-number">150+</div>
                        <div class="stats-label">Prestasi</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-icon"><i class="fas fa-building"></i></div>
                        <div class="stats-number">12+</div>
                        <div class="stats-label">Jurusan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KONTEN --}}
    <main>
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5><i class="fas fa-school me-2"></i>SMK Negeri 7 Jakarta</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Jl. Percetakan Negara IX No. 4<br>Jakarta Pusat, DKI Jakarta</p>
                    <p><i class="fas fa-phone me-2"></i>(021) 4241330</p>
                    <p><i class="fas fa-envelope me-2"></i>info@smkn7jakarta.sch.id</p>
                </div>
                
                <div class="footer-section">
                    <h5>Menu Utama</h5>
                    <a href="/"><i class="fas fa-angle-right me-2"></i>Beranda</a>
                    <a href="/biodata"><i class="fas fa-angle-right me-2"></i>Biodata</a>
                    <a href="/sejarah"><i class="fas fa-angle-right me-2"></i>Sejarah</a>
                    <a href="/contact"><i class="fas fa-angle-right me-2"></i>Kontak</a>
                </div>
                
                <div class="footer-section">
                    <h5>Program Keahlian</h5>
                    <a href="#"><i class="fas fa-angle-right me-2"></i>Rekayasa Perangkat Lunak</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i>Teknik Komputer Jaringan</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i>Multimedia</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i>Desain Komunikasi Visual</a>
                </div>
                
                <div class="footer-section">
                    <h5>Ikuti Kami</h5>
                    <div class="social-links">
                        <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon" title="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">© {{ date('Y') }} SMK Negeri 7 Jakarta. All Rights Reserved. | Made with <i class="fas fa-trophy"></i> by Faisal Rauf</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>