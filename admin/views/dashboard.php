<?php
// Query tetap sama sesuai permintaan (Tanpa mengubah fungsi)
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM input_aspirasi"));
$menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='Menunggu'"));
$proses   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='Proses'"));
$selesai  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='Selesai'"));
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    :root {
        --primary: #4f46e5;
        /* Indigo Utama */
        --primary-light: #eef2ff;
        --bg-main: #f8fafc;
        --text-dark: #0f172a;
        /* Slate 900 */
        --text-slate: #64748b;
        /* Slate 500 */
    }

    .dashboard-wrapper {
        padding: 20px 0;
        font-family: 'Inter', sans-serif;
    }

    /* GLASS CARD STATS - Diselaraskan dengan Index */
    .stat-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        background: #ffffff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        border-color: var(--primary);
    }

    .icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* Warna Kategori Status */
    .color-1 {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Indigo */
    .color-2 {
        background: #fff7ed;
        color: #ea580c;
    }

    /* Orange */
    .color-3 {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Blue */
    .color-4 {
        background: #f0fdf4;
        color: #16a34a;
    }

    /* Green */

    .stat-info .label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-slate);
        display: block;
        margin-bottom: 2px;
    }

    .stat-info .number {
        font-size: 28px;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -1px;
    }

    /* HERO SECTION */
    .hero-container {
        background: #ffffff;
        border-radius: 24px;
        padding: 60px 40px;
        margin-top: 25px;
        position: relative;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        z-index: 0;
        opacity: 0.6;
    }

    .shape-1 {
        top: -20px;
        right: -20px;
        width: 200px;
        height: 200px;
        background: rgba(79, 70, 229, 0.15);
    }

    .shape-2 {
        bottom: -40px;
        left: -20px;
        width: 250px;
        height: 250px;
        background: rgba(99, 102, 241, 0.1);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .welcome-badge {
        background: var(--primary-light);
        color: var(--primary);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-bottom: 20px;
    }

    .hero-title {
        font-size: 36px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 15px;
        letter-spacing: -1.5px;
    }

    .hero-desc {
        font-size: 16px;
        color: var(--text-slate);
        max-width: 650px;
        margin: 0 auto 35px;
        line-height: 1.6;
    }

    /* ACTION BUTTONS */
    .btn-main {
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.2s;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-filled {
        background: var(--primary);
        color: white;
    }

    .btn-filled:hover {
        background: #4338ca;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
    }

    .btn-outline {
        background: white;
        color: var(--text-dark);
        border: 1px solid #e2e8f0;
    }

    .btn-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-light);
    }

    /* ANIMATION */
    .animate-up {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="dashboard-wrapper">
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4 animate-up" style="animation-delay: 0.1s;">
            <div class="stat-card">
                <div class="icon-circle color-1">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-info">
                    <span class="label">Total Aspirasi</span>
                    <span class="number"><?= $total; ?></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4 animate-up" style="animation-delay: 0.2s;">
            <div class="stat-card">
                <div class="icon-circle color-2">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="label">Menunggu</span>
                    <span class="number"><?= $menunggu; ?></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4 animate-up" style="animation-delay: 0.3s;">
            <div class="stat-card">
                <div class="icon-circle color-3">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
                <div class="stat-info">
                    <span class="label">Diproses</span>
                    <span class="number"><?= $proses; ?></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4 animate-up" style="animation-delay: 0.4s;">
            <div class="stat-card">
                <div class="icon-circle color-4">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="label">Selesai</span>
                    <span class="number"><?= $selesai; ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-container animate-up" style="animation-delay: 0.5s;">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>

        <div class="hero-content text-center">
            <div class="welcome-badge">
                <i class="fas fa-circle-check mr-1"></i> System Online
            </div>

            <h1 class="hero-title">Halo, Admin Utama</h1>

            <p class="hero-desc">
                Pantau dan kelola seluruh aspirasi sarana prasarana sekolah dalam satu dasbor.
                Saat ini terdapat <b><?= $menunggu; ?> laporan baru</b> yang memerlukan tindakan verifikasi Anda segera.
            </p>

            <div class="action-btns">
                <a href="?page=pengaduan" class="btn-main btn-filled">
                    <span>Tinjau Laporan</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="?page=siswa_list" class="btn-main btn-outline">
                    <span>Database Siswa</span>
                    <i class="fas fa-users"></i>
                </a>
            </div>
        </div>
    </div>
</div>