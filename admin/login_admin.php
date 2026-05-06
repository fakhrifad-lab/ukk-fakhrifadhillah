<?php
session_start();
require_once __DIR__ . '/../config/no_cache.php';

// JIKA SUDAH LOGIN
if (isset($_SESSION["status"]) && $_SESSION["status"] === 'login' && isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | E-Reporting</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        :root {
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-input: #f8fafc;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #fff;
            overflow: hidden;
        }

        .split-container {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* --- Sisi Kiri (Form Login) --- */
        .login-section {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            z-index: 10;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
            /* Sedikit diperkecil agar lebih compact */
            animation: fadeIn 0.8s ease-out;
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

        /* --- Sisi Kanan (Visual/Gambar) --- */
        .visual-section {
            flex: 1.2;
            position: relative;
            background: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2069&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 60px;
        }

        /* Overlay lebih halus dengan glassmorphism sedikit */
        .visual-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.85) 0%, rgba(15, 23, 42, 0.95) 100%);
        }

        .visual-content {
            position: relative;
            z-index: 2;
            max-width: 500px;
        }

        .visual-content h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -0.04em;
        }

        /* --- Styling Elemen Form --- */
        .logo-wrapper {
            width: 54px;
            height: 54px;
            background: var(--bg-input);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .logo-sekolah {
            width: 30px;
            height: auto;
            border-radius: 4px;
        }

        .card-title {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 1.85rem;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: var(--text-light);
            margin-bottom: 35px;
            font-size: 0.95rem;
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            /* Warna icon lebih netral */
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .form-control {
            height: 52px;
            background-color: var(--bg-input) !important;
            border: 1.5px solid transparent !important;
            border-radius: 10px !important;
            padding-left: 45px !important;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-dark);
            transition: all 0.2s ease-in-out;
        }

        .form-control:focus {
            border-color: var(--accent) !important;
            background-color: #fff !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
        }

        /* Icon berubah warna saat input fokus */
        .form-control:focus+.input-icon {
            color: var(--accent);
        }

        .btn-login {
            background: var(--accent);
            color: white;
            border: none;
            height: 52px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 12px;
            letter-spacing: 0.01em;
        }

        .btn-login:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
            color: white;
        }

        /* --- Responsive --- */
        @media (max-width: 992px) {
            .visual-section {
                display: none;
            }

            body {
                overflow-y: auto;
            }

            .login-section {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="split-container">
        <section class="login-section">
            <div class="login-box">
                <div class="logo-wrapper">
                    <img src="../assets/img/logo.jpeg" class="logo-sekolah" alt="Logo">
                </div>

                <h2 class="card-title">Admin Access</h2>
                <p class="card-subtitle">Silakan masuk untuk mengelola sistem.</p>

                <form action="proses_login.php" method="post">
                    <div class="form-group">
                        <input name="username" type="text" class="form-control" placeholder="Username" required autofocus>
                        <i class="fas fa-user input-icon"></i>
                    </div>

                    <div class="form-group">
                        <input name="password" type="password" class="form-control" placeholder="Password" required>
                        <i class="fas fa-lock input-icon"></i>
                    </div>

                    <button type="submit" name="login_admin" class="btn-login">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right" style="font-size: 0.8rem;"></i>
                    </button>
                </form>

                <p style="margin-top: 50px; font-size: 0.75rem; color: #cbd5e1; text-align: center;">
                    &copy; 2026 Admin Panel &bull; Sistem Pelaporan Sekolah
                </p>
            </div>
        </section>

        <section class="visual-section">
            <div class="visual-content">
                <h1>Control Center.</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; font-weight: 400; line-height: 1.6;">
                    Kelola data, pantau laporan, dan ambil keputusan dengan cepat melalui dashboard admin yang terintegrasi.
                </p>
            </div>
        </section>
    </div>

    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>