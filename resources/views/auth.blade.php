<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung BloodConnect - Registrasi Admin & Donor</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --bright-red: #e63946;
            --dark-red: #b91c1c;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #ffffff, #fff5f5, #ffebee, #ffffff);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .auth-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.05);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: flex;
            border: 1px solid rgba(230, 57, 70, 0.1);
        }

        /* Sisi Kiri (Visual) */
        .auth-visual {
            background: linear-gradient(135deg, var(--dark-red), var(--bright-red));
            padding: 50px;
            color: white;
            width: 40%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Sisi Kanan (Form) */
        .auth-form-container {
            padding: 50px;
            width: 60%;
            background: white;
        }

        .nav-pills .nav-link {
            border-radius: 12px;
            padding: 12px 20px;
            color: #666;
            font-weight: 600;
            transition: 0.3s;
            border: 1px solid #f0f0f0;
            margin-right: 10px;
        }

        .nav-pills .nav-link.active {
            background-color: var(--bright-red) !important;
            color: white;
            border-color: var(--bright-red);
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.2);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 18px;
            border: 1px solid #eee;
            background: #fafafa;
        }

        .form-control:focus {
            border-color: var(--bright-red);
            box-shadow: 0 0 0 0.25rem rgba(230, 57, 70, 0.1);
            background: white;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--bright-red), var(--dark-red));
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(230, 57, 70, 0.3);
            color: white;
        }

        @media (max-width: 768px) {
            .auth-card { flex-direction: column; }
            .auth-visual { width: 100%; padding: 30px; }
            .auth-form-container { width: 100%; padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="auth-card animate__animated animate__zoomIn">
        <div class="auth-visual d-none d-md-flex">
            <h2 class="fw-bold mb-4">Selamat Datang di Ekosistem BloodConnect</h2>
            <p class="mb-5" style="opacity: 0.9;">Mari mendaftarkan instansi atau dirimu untuk membantu sesama secara real-time.</p>
            <div class="d-flex align-items-center mb-3">
                <i class="fa-solid fa-circle-check me-3 fs-4"></i>
                <span>Verifikasi Data Medis Aman</span>
            </div>
            <div class="d-flex align-items-center mb-3">
                <i class="fa-solid fa-circle-check me-3 fs-4"></i>
                <span>Sistem Notifikasi Cerdas</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-3 fs-4"></i>
                <span>Integrasi AI Forecasting</span>
            </div>
        </div>

        <div class="auth-form-container">
            <div class="mb-4">
                <a href="/" class="text-decoration-none text-muted small fw-bold mb-3 d-inline-block">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
                <h3 class="fw-bold">Buat Akun Baru</h3>
                <p class="text-muted small">Pilih tipe akun untuk memulai pendaftaran.</p>
            </div>

            <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-donor-tab" data-bs-toggle="pill" data-bs-target="#pills-donor" type="button"><i class="fa-solid fa-user me-2"></i>Pendonor</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button"><i class="fa-solid fa-hospital me-2"></i>Admin Faskes</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-donor">
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama sesuai KTP">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" class="form-control" placeholder="nama@email.com">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Golongan Darah</label>
                                <select class="form-select form-control">
                                    <option>Pilih</option>
                                    <option>A+</option><option>A-</option>
                                    <option>B+</option><option>B-</option>
                                    <option>AB+</option><option>AB-</option>
                                    <option>O+</option><option>O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">No. WhatsApp</label>
                                <input type="text" class="form-control" placeholder="0812...">
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-submit">Daftar Sebagai Pendonor</button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="pills-admin">
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Rumah Sakit / PMI</label>
                            <input type="text" class="form-control" placeholder="Contoh: RSUD Dr. Soetomo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Institusi (Email Admin)</label>
                            <input type="email" class="form-control" placeholder="admin.rs@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Unggah Dokumen Legalitas (PDF/JPG)</label>
                            <input type="file" class="form-control">
                            <div class="form-text mt-1" style="font-size: 0.7rem;">Dibutuhkan untuk verifikasi Super Admin.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kata Sandi</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-submit">Ajukan Pendaftaran Admin</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="small text-muted">Sudah punya akun? <a href="#" class="text-danger fw-bold text-decoration-none">Masuk di sini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>