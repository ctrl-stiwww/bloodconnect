<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodConnect - Setetes Darah, Sejuta Harapan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* Background Gradasi Merah yang Bergerak */
            background: linear-gradient(-45deg, #ffffff, #fff5f5, #ffebee, #ffffff);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* --- NAVIGATOR --- */
        .navbar {
            padding: 1.2rem 0;
            background: white !important;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: #4a4a4a !important;
            margin: 0 15px;
            transition: 0.3s;
        }

        .nav-link:hover { color: #e63946 !important; }

        .btn-login {
            background: #e63946;
            border: none;
            padding: 10px 28px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover { background: #b91c1c; color: white; transform: translateY(-2px); }

        /* --- HERO --- */
        .hero-section { padding: 80px 0 60px; text-align: center; }
        
        .badge-live {
            background: #fff1f2;
            color: #e63946;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 25px;
        }

        .hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.2; }
        .hero-title span { color: #e63946; }

        /* --- STOCK CARDS --- */
        .stock-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #f0f0f0;
            transition: 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            position: relative;
        }

        .stock-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .drop-img { position: absolute; right: 20px; top: 20px; width: 30px; opacity: 0.2; }
        .status-aman { color: #10b981; font-weight: 700; font-size: 0.75rem; }
        .status-kritis { color: #ef4444; font-weight: 700; font-size: 0.75rem; }

        /* --- MAPS --- */
        .map-container {
            background: #1e1e2d;
            border-radius: 30px;
            padding: 40px;
            color: white;
            margin-top: 50px;
        }

        .hospital-item {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hospital-address { color: #d1d1d6 !important; font-size: 0.85rem; }

        /* --- STATS & FEATURES --- */
        .feature-box { text-align: center; padding: 20px; }
        .feature-icon { font-size: 2rem; margin-bottom: 15px; display: block; }
        .stat-divider { height: 40px; width: 1px; background: #eee; }

        footer { padding: 40px 0; border-top: 1px solid #f0f0f0; margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top animate__animated animate__fadeInDown">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fa-solid fa-heart text-danger me-2 fs-3"></i>
                <span class="fw-bold fs-4" style="color: #e63946;">BloodConnect</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav mx-auto">
                    <a class="nav-link" href="#"><i class="fa-solid fa-mobile-screen-button me-1"></i> DONOR</a>
                    <a class="nav-link" href="#"><i class="fa-solid fa-database me-1"></i> ADMIN RS</a>
                    <a class="nav-link" href="#"><i class="fa-solid fa-magnifying-glass me-1"></i> CEK STOK</a>
                </div>
                <a href="{{ route('register') }}" class="btn btn-login">Masuk / Daftar</a>
            </div>
        </div>
    </nav>

    <header class="hero-section container">
        <div class="animate__animated animate__fadeIn">
            <span class="badge-live">LIVE STOCK UPDATES</span>
            <h1 class="hero-title fw-bold mb-4">Setetes Darah,<br><span>Sejuta Harapan.</span></h1>
            <p class="text-muted mb-5 mx-auto" style="max-width: 600px;">Platform digital terintegrasi untuk mempercepat distribusi darah darurat dan memudahkan proses donor secara modern.</p>
            <div>
                <a href="{{ route('register') }}" class="btn btn-login px-5 py-3 fs-5 shadow-lg">
    Mulai Donor Sekarang <i class="fa-solid fa-chevron-right ms-2 small"></i>
</a>
            </div>
        </div>
    </header>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-6 col-md-3"><div class="stock-card"><i class="fa-solid fa-droplet drop-img"></i><h3 class="fw-bold text-danger">A+</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">12</span> <span class="status-aman ms-2">● STOK AMAN</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">A-</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">5</span> <span class="status-aman ms-2">● STOK AMAN</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">B+</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">8</span> <span class="status-aman ms-2">● STOK AMAN</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">B-</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">2</span> <span class="status-kritis ms-2">● STOK KRITIS</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">AB+</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">4</span> <span class="status-kritis ms-2">● STOK KRITIS</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">AB-</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">1</span> <span class="status-kritis ms-2">● STOK KRITIS</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">O+</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">25</span> <span class="status-aman ms-2">● STOK AMAN</span></div></div>
            <div class="col-6 col-md-3"><div class="stock-card"><h3 class="fw-bold text-danger">O-</h3><p class="text-muted small mb-3">KANTUNG TERSEDIA</p><span class="h2 fw-bold">3</span> <span class="status-kritis ms-2">● STOK KRITIS</span></div></div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="map-container">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <h4 class="fw-bold mb-4">Cari Rumah Sakit Terdekat</h4>
                    <div class="hospital-item d-flex justify-content-between align-items-center">
                        <div><span class="fw-bold">RS Hasan Sadikin</span><br><span class="hospital-address">Jl. Pasteur No.38, Bandung</span></div>
                        <div class="text-end text-danger fw-bold">1.2 km</div>
                    </div>
                    <div class="hospital-item d-flex justify-content-between align-items-center">
                        <div><span class="fw-bold text-white-50">RS Borromeus</span><br><span class="hospital-address">Jl. Ir. H. Juanda No.100, Bandung</span></div>
                        <div class="text-end text-white-50 fw-bold">3.5 km</div>
                    </div>
                    <a href="#" class="text-danger text-decoration-none fw-bold">Lihat Semua Faskes <i class="fa-solid fa-chevron-right ms-1"></i></a>
                </div>
                <div class="col-md-7 text-center">
                    <div class="p-5 border border-secondary border-dashed rounded-4 text-white-50">
                        [ Peta Interaktif - Preview Saja ]
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row text-center">
            <div class="col-md-4 feature-box">
                <span class="feature-icon text-danger"><i class="fa-solid fa-shield-heart"></i></span>
                <h5 class="fw-bold">Aman & Higienis</h5>
                <p class="text-muted small">Proses donor dilakukan oleh tenaga profesional dengan standar medis tertinggi.</p>
            </div>
            <div class="col-md-4 feature-box">
                <span class="feature-icon text-primary"><i class="fa-solid fa-chart-line"></i></span>
                <h5 class="fw-bold">Manfaat Kesehatan</h5>
                <p class="text-muted small">Donor darah rutin membantu meregenerasi sel darah merah dan kesehatan jantung.</p>
            </div>
            <div class="col-md-4 feature-box">
                <span class="feature-icon text-success"><i class="fa-solid fa-people-group"></i></span>
                <h5 class="fw-bold">Dampak Sosial</h5>
                <p class="text-muted small">Satu kantung darah yang Anda berikan dapat menyelamatkan hingga tiga nyawa.</p>
            </div>
        </div>
    </section>

    <div class="container py-5 border-top">
        <div class="d-flex justify-content-center align-items-center gap-5 text-center flex-wrap">
            <div><h2 class="fw-bold text-danger mb-0">4,230</h2><small class="text-muted fw-bold">PENDONOR AKTIF</small></div>
            <div class="stat-divider d-none d-md-block"></div>
            <div><h2 class="fw-bold text-primary mb-0">128</h2><small class="text-muted fw-bold">FASKES MITRA</small></div>
            <div class="stat-divider d-none d-md-block"></div>
            <div><h2 class="fw-bold text-success mb-0">8,512</h2><small class="text-muted fw-bold">NYAWA TERTOLONG</small></div>
        </div>
    </div>

    <footer>
        <p class="text-muted small">&copy; 2024 BloodConnect Platform. All rights reserved.</p>
    </footer>

    <div class="modal fade" id="modalDonor" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 30px;">
                <div class="modal-body p-5 text-center">
                    <i class="fa-solid fa-heart-pulse text-danger mb-4 animate__animated animate__heartBeat animate__infinite" style="font-size: 4rem;"></i>
                    <h3 class="fw-bold mb-3">Siap Menjadi Pahlawan?</h3>
                    <a href="{{ route('register') }}" class="btn btn-login w-100 py-3 mb-2 text-center d-block">
    Daftar Donor Sekarang
</a>
                    <button class="btn btn-light w-100 py-3 fw-bold" data-bs-dismiss="modal">Nanti Saja</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>