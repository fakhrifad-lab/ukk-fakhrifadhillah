<?php
require_once __DIR__ . '/auth.php';
wajibLoginSiswa();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require_once __DIR__ . '/../config/no_cache.php';
    app_render_live_reload(12000); ?>
    <title>Dashboard Siswa | E-Aspirasi</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-navy: #0a192f;
            --brand-navy-light: #112240;
            --brand-blue: #1f6f8b;
            --brand-cyan: #4fb0c6;
            --brand-gold: #f2b84b;
            --brand-gold-soft: #ffe4ad;
            --surface-glass: rgba(255, 255, 255, 0.03);
            --surface-border: rgba(255, 255, 255, 0.08);
            --text-main: #e6f1ff;
            --text-dim: #8892b0;
            --shadow-sm: 0 10px 30px -15px rgba(2, 12, 27, 0.7);
            --shadow-lg: 0 20px 30px -10px rgba(2, 12, 27, 0.5);
        }

        * {
            box-sizing: border-box;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--brand-navy);
            color: var(--text-main);
            margin: 0;
            overflow-x: hidden;
            line-height: 1.7;
        }

        .dashboard-shell {
            position: relative;
            min-height: 100vh;
            /* Gradient lebih halus untuk kesan premium */
            background:
                radial-gradient(circle at 10% 10%, rgba(31, 111, 139, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(242, 184, 75, 0.04) 0%, transparent 40%);
        }

        /* Animated Grid Overlay */
        .grid-overlay {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(var(--surface-border) 1px, transparent 1px),
                linear-gradient(90deg, var(--surface-border) 1px, transparent 1px);
            background-size: 50px 50px;
            mask-image: radial-gradient(ellipse at center, black, transparent 80%);
            pointer-events: none;
            opacity: 0.4;
        }

        .content-wrap {
            position: relative;
            z-index: 2;
            padding: 40px 0 100px;
        }

        /* Navbar Style Pills */
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pill-group {
            display: flex;
            gap: 12px;
        }

        .glass-pill {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            border-radius: 100px;
            background: var(--surface-glass);
            border: 1px solid var(--surface-border);
            backdrop-filter: blur(12px);
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .glass-pill i {
            color: var(--brand-gold);
        }

        .glass-pill.user i {
            color: var(--brand-cyan);
        }

        .logout-pill {
            background: rgba(255, 78, 78, 0.05);
            border: 1px solid rgba(255, 78, 78, 0.2);
            color: #ff6b6b;
            text-decoration: none !important;
        }

        .logout-pill:hover {
            background: rgba(255, 78, 78, 0.15);
            transform: scale(1.05);
        }

        /* Hero Section */
        .hero-panel {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.01));
            border: 1px solid var(--surface-border);
            border-radius: 40px;
            padding: 60px;
            margin-bottom: 50px;
            position: relative;
            box-shadow: var(--shadow-sm);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--brand-gold);
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.7rem;
            margin-bottom: 25px;
            padding: 6px 16px;
            background: rgba(242, 184, 75, 0.1);
            border-radius: 50px;
        }

        .main-title {
            font-size: clamp(2.5rem, 6vw, 3.8rem);
            font-weight: 800;
            letter-spacing: -0.05em;
            line-height: 1;
            margin-bottom: 25px;
        }

        .main-title .accent {
            background: linear-gradient(135deg, var(--brand-gold) 0%, #fff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }

        .sub-title {
            color: var(--text-dim);
            font-size: 1.1rem;
            max-width: 550px;
            margin-bottom: 40px;
        }

        /* New Feature Cards */
        .feature-card {
            background: #ffffff;
            border-radius: 30px;
            padding: 40px;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.4);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon.primary {
            background: linear-gradient(135deg, #0f172a, var(--brand-blue));
            color: #fff;
        }

        .feature-icon.warning {
            background: linear-gradient(135deg, #b45309, var(--brand-gold));
            color: #fff;
        }

        .feature-icon.success {
            background: linear-gradient(135deg, #065f46, #34d399);
            color: #fff;
        }

        .feature-card h3 {
            color: var(--brand-navy);
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 30px;
            flex-grow: 1;
        }

        .feature-btn {
            padding: 16px;
            border-radius: 18px;
            font-weight: 700;
            text-align: center;
            text-decoration: none !important;
            font-size: 0.9rem;
        }

        .feature-btn.primary {
            background: #f1f5f9;
            color: var(--brand-navy);
        }

        .feature-btn.primary:hover {
            background: var(--brand-navy);
            color: #fff;
        }

        .feature-btn.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .feature-btn.warning:hover {
            background: var(--brand-gold);
            color: #fff;
        }

        .feature-btn.success {
            background: #d1fae5;
            color: #065f46;
        }

        .feature-btn.success:hover {
            background: #059669;
            color: #fff;
        }

        /* Tips Panel */
        .tips-panel {
            background: var(--brand-navy-light);
            border: 1px solid var(--surface-border);
            border-radius: 35px;
            padding: 50px;
            margin-top: 60px;
        }

        .tip-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--surface-border);
            padding: 30px;
            border-radius: 25px;
            height: 100%;
        }

        .tip-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--brand-gold);
        }

        .tip-item i {
            background: linear-gradient(135deg, var(--brand-gold), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: block;
        }

        /* Floating Note */
        .floating-status {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--brand-gold);
            color: var(--brand-navy);
            padding: 14px 28px;
            border-radius: 100px;
            font-weight: 800;
            box-shadow: 0 15px 35px rgba(242, 184, 75, 0.25);
            z-index: 1000;
            font-size: 0.85rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .hero-panel {
                padding: 40px 30px;
            }

            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .pill-group {
                flex-direction: column;
            }

            .floating-status {
                left: 30px;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-shell">
        <div class="grid-overlay"></div>

        <div class="content-wrap">
            <div class="container">
                <div class="nav-container">
                    <div class="pill-group">
                        <div class="glass-pill">
                            <i class="fas fa-bullhorn"></i>
                            <span>E-Aspirasi Siswa</span>
                        </div>
                        <div class="glass-pill">
                            <i class="fas fa-clock"></i>
                            <span id="liveClock">00:00:00</span>
                        </div>
                    </div>

                    <div class="pill-group">
                        <div class="glass-pill user">
                            <i class="fas fa-user-astronaut"></i>
                            <span><?= siswaSudahLogin() ? htmlspecialchars(siswaNamaLogin()) : 'Tamu'; ?></span>
                        </div>
                        <?php if (siswaSudahLogin()): ?>
                            <a href="logout.php" class="glass-pill logout-pill">
                                <i class="fas fa-power-off"></i> Keluar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="eyebrow">
                                <i class="fas fa-shield-halved"></i> Official Student Hub
                            </div>
                            <h1 class="main-title">Wadah aspirasi<br><span class="accent">masa kini.</span></h1>
                            <p class="sub-title">Ubah keluhan menjadi perubahan. Laporkan kendala fasilitas sekolah Anda secara digital, transparan, dan terorganisir.</p>
                            <a href="form_aspirasi.php" class="btn btn-warning px-5 py-3 shadow-lg" style="border-radius:20px; background: var(--brand-gold); color: var(--brand-navy); font-weight: 800; border:none;">
                                Buat Laporan Baru <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                        <div class="col-lg-5 d-none d-lg-block">
                            <div class="text-right" style="opacity: 0.1; font-size: 15rem;">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon primary">
                                <i class="fas fa-feather-pointed"></i>
                            </div>
                            <h3>Buat Aspirasi</h3>
                            <p>Sampaikan detail kerusakan atau ide perbaikan fasilitas dengan antarmuka yang intuitif.</p>
                            <a href="form_aspirasi.php" class="feature-btn primary">Mulai Menulis</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon warning">
                                <i class="fas fa-bolt-lightning"></i>
                            </div>
                            <h3>Cek Status</h3>
                            <p>Pantau proses tindak lanjut laporan Anda secara real-time langsung dari genggaman.</p>
                            <a href="status_aspirasi.php" class="feature-btn warning">Lihat Progres</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon success">
                                <i class="fas fa-box-archive"></i>
                            </div>
                            <h3>Histori</h3>
                            <p>Arsip lengkap seluruh aspirasi yang pernah Anda kirimkan untuk transparansi data.</p>
                            <a href="histori_aspirasi.php" class="feature-btn success">Buka Arsip</a>
                        </div>
                    </div>
                </div>

                <div class="tips-panel">
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div style="width: 50px; height: 2px; background: var(--brand-gold);"></div>
                        <h4 class="m-0 font-weight-bold text-white text-uppercase" style="letter-spacing: 2px; font-size: 1rem;">Tips Laporan Efektif</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="tip-item">
                                <i class="fas fa-location-dot"></i>
                                <h5 class="text-white font-weight-bold mb-2">Lokasi Jelas</h5>
                                <p class="text-muted small m-0">Sertakan detail seperti nomor ruang atau posisi spesifik di area sekolah.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="tip-item">
                                <i class="fas fa-images"></i>
                                <h5 class="text-white font-weight-bold mb-2">Foto Bukti</h5>
                                <p class="text-muted small m-0">Laporan dengan foto visual memiliki prioritas lebih tinggi untuk divalidasi.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="tip-item">
                                <i class="fas fa-layer-group"></i>
                                <h5 class="text-white font-weight-bold mb-2">Satu Topik</h5>
                                <p class="text-muted small m-0">Gunakan satu laporan untuk satu masalah agar admin lebih fokus bekerja.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="floating-status">
        <span class="spinner-grow spinner-grow-sm text-dark" role="status"></span>
        Sistem Siap Digunakan
    </div>

    <script>
        function updateClock() {
            const clockElement = document.getElementById('liveClock');
            if (!clockElement) return;
            const now = new Date();
            clockElement.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Refresh status secara berkala tanpa reload seluruh halaman jika memungkinkan
        // Namun sesuai instruksi fungsi tetap, maka auto-reload dipertahankan
        setInterval(function() {
            location.reload();
        }, 60000); // Diubah ke 60 detik agar tidak terlalu mengganggu user
    </script>
</body>

</html>