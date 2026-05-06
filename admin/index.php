<?php
include("auth.php");
require_once('../config/koneksi.php');

// Tentukan halaman aktif
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin | E-Aspirasi</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        :root {
            --accent: #4f46e5;
            /* Indigo Utama */
            --accent-hover: #4338ca;
            --sidebar-bg: #0f172a;
            /* Slate 900 */
            --bg-body: #f8fafc;
            /* Slate 50 */
            --text-dark: #0f172a;
            --text-light: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
        }

        /* --- SIDEBAR CUSTOMIZATION --- */
        .sidebar {
            background: var(--sidebar-bg) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand {
            padding: 2.5rem 1.5rem !important;
        }

        .sidebar-brand-text {
            font-weight: 800;
            text-transform: none;
            font-size: 1.25rem;
            letter-spacing: -1px;
            color: white !important;
        }

        .sidebar-brand-icon i {
            color: var(--accent) !important;
        }

        .nav-item .nav-link {
            margin: 0.3rem 1rem;
            border-radius: 10px;
            padding: 0.85rem 1.2rem !important;
            font-weight: 500;
            color: #94a3b8 !important;
            transition: all 0.2s;
        }

        .nav-item .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff !important;
        }

        .nav-item.active .nav-link {
            background: var(--accent) !important;
            color: #fff !important;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        /* --- TOPBAR --- */
        .topbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            height: 4.5rem;
        }

        .topbar h4 {
            font-weight: 700;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .img-profile {
            border: 2px solid white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }

        .username {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .role {
            font-size: 0.75rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* --- CONTENT CARDS --- */
        .container-fluid {
            padding: 2rem !important;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02) !important;
        }

        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1.25rem !important;
        }

        /* --- UI BUTTONS --- */
        .btn-primary {
            background-color: var(--accent) !important;
            border-color: var(--accent) !important;
            border-radius: 10px !important;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover) !important;
            transform: translateY(-1px);
        }

        .sticky-footer {
            background: transparent !important;
            color: var(--text-light);
            font-size: 0.8rem;
        }

        /* --- DROPDOWN --- */
        .dropdown-menu {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .dropdown-item {
            font-weight: 500;
            padding: 0.7rem 1.2rem !important;
            border-radius: 8px;
            margin: 0 0.4rem;
            width: auto;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center" href="?page=dashboard">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="sidebar-brand-text mx-2">Admin Panel</div>
            </a>

            <div class="sidebar-heading px-4 mt-3 mb-1 text-uppercase small opacity-50" style="font-size: 0.65rem; letter-spacing: 1px; color: #94a3b8;">Main Menu</div>

            <li class="nav-item <?= ($page == 'dashboard') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=dashboard">
                    <i class="fas fa-fw fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading px-4 mb-1 text-uppercase small opacity-50" style="font-size: 0.65rem; letter-spacing: 1px; color: #94a3b8;">Management</div>

            <li class="nav-item <?= ($page == 'pengaduan' || $page == 'cek_pengaduan') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=pengaduan">
                    <i class="fas fa-fw fa-envelope-open-text"></i>
                    <span>Data Pengaduan</span>
                </a>
            </li>

            <li class="nav-item <?= ($page == 'kategori') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=kategori">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Kategori Sarana</span>
                </a>
            </li>

            <li class="nav-item <?= ($page == 'siswa_list') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=siswa_list">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Data Siswa</span>
                </a>
            </li>

            <li class="nav-item <?= ($page == 'laporan') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=laporan">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow-sm">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars text-primary" style="color: var(--accent) !important;"></i>
                    </button>

                    <div class="d-none d-sm-inline-block mr-auto ml-md-3">
                        <h4 class="mb-0">Control Center</h4>
                    </div>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="mr-3 d-none d-lg-block text-right">
                                    <span class="d-block username"><?= $_SESSION['username']; ?></span>
                                    <span class="role">Head Admin</span>
                                </div>
                                <img class="img-profile rounded-circle" src="../assets/img/admin.png" width="35" height="35">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <a class="dropdown-item text-danger logout-link" href="logout_admin.php">
                                    <i class="fas fa-power-off fa-sm fa-fw mr-2 opacity-70"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <?php
                    switch ($page) {
                        case 'pengaduan':
                            include "views/data_pengaduan.php";
                            break;
                        case 'kategori':
                            include "views/kategori_pengaduan.php";
                            break;
                        case 'tambah_kategori':
                            include "views/tambah_kategori.php";
                            break;
                        case 'edit_kategori':
                            include "views/edit_kategori.php";
                            break;
                        case 'hapus_kategori':
                            include "views/hapus_kategori.php";
                            break;
                        case 'hapus_pengaduan':
                            include "views/hapus_pengaduan.php";
                            break;
                        case 'siswa_list':
                            include "views/siswa_list.php";
                            break;
                         case 'siswa_detail':
                             include "views/siswa_detail.php";
                             break;
                         case 'laporan':
                             include "views/laporan.php";
                             break;
                         default:
                             include "views/dashboard.php";
                             break;
                    }
                    ?>
                </div>

            </div>

            <footer class="sticky-footer">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; 2026 Admin Panel &bull; Sistem Pelaporan Sekolah</span>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <a class="scroll-to-top rounded-circle shadow" href="#page-top" style="background: var(--accent);">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../assets/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var logoutLink = document.querySelector('.logout-link');
            if (logoutLink) {
                logoutLink.addEventListener('click', function(event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Keluar',
                        text: "Selesaikan semua pekerjaan sebelum keluar.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#94a3b8',
                        confirmButtonText: 'Ya, Keluar Sesi',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = logoutLink.href;
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>