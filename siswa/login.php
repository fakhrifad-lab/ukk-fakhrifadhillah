<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

if (siswaSudahLogin()) {
    header('Location: status_aspirasi.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = mysqli_real_escape_string($koneksi, trim($_POST['nis'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($nis === '' || $password === '') {
        $error = 'NIS dan password wajib diisi.';
    } else {
        $query = mysqli_query($koneksi, "SELECT nis, nama, kelas, password FROM siswa WHERE nis='$nis' LIMIT 1");

        if ($query && mysqli_num_rows($query) > 0) {
            $siswa = mysqli_fetch_assoc($query);
            $storedHash = $siswa['password'];

            if (empty($storedHash)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($koneksi, "UPDATE siswa SET password='$newHash' WHERE nis='$nis'");
                $storedHash = $newHash;
            }

            if (password_verify($password, $storedHash)) {
                $_SESSION['siswa_login'] = true;
                $_SESSION['siswa_nis'] = $siswa['nis'];
                $_SESSION['siswa_nama'] = $siswa['nama'] ?? '';
                $_SESSION['siswa_kelas'] = $siswa['kelas'] ?? '';

                header('Location: index.php');
                exit;
            } else {
                $error = 'NIS atau password salah.';
            }
        } else {
            $error = 'NIS belum terdaftar. Silakan daftar terlebih dahulu.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | E-Aspirasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Palette Warna Diselaraskan dengan Dashboard */
            --brand-navy: #0a192f;
            --brand-navy-light: #112240;
            --brand-gold: #f2b84b;
            --brand-gold-hover: #d8a03d;
            --text-main: #1e293b;
            --text-sub: #64748b;
            --bg-input: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body,
        html {
            height: 100%;
            overflow: hidden;
            background-color: var(--brand-navy);
        }

        .main-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* Sisi Kiri: Form Login */
        .login-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 40px;
            overflow-y: auto;
            position: relative;
        }

        .login-content {
            width: 100%;
            max-width: 400px;
        }

        /* Sisi Kanan: Visual dengan Overlay Navy-Gold */
        .visual-side {
            flex: 1.2;
            background: linear-gradient(135deg, rgba(10, 25, 47, 0.92), rgba(28, 78, 128, 0.8)),
                url('https://images.unsplash.com/photo-1523050853063-8931a677353d?auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
            color: white;
            position: relative;
        }

        /* Grid Overlay Agar Senada dengan Dashboard */
        .visual-side::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        @media (max-width: 992px) {
            .visual-side {
                display: none;
            }
        }

        .brand-logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--brand-navy);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo i {
            color: var(--brand-gold);
            filter: drop-shadow(0 2px 4px rgba(242, 184, 75, 0.3));
        }

        .header-text h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--brand-navy);
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .header-text p {
            color: var(--text-sub);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--brand-navy);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: var(--bg-input);
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand-gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(242, 184, 75, 0.15);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: var(--brand-navy);
        }

        .btn-login {
            width: 100%;
            height: 52px;
            background: var(--brand-navy);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: #112240;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(10, 25, 47, 0.3);
        }

        .alert {
            background: #fff1f2;
            color: #e11d48;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            border-left: 5px solid #e11d48;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .visual-side h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .visual-side h1 span {
            color: var(--brand-gold);
        }

        .visual-side p {
            font-size: 1.1rem;
            opacity: 0.85;
            max-width: 500px;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        .footer-link {
            margin-top: 35px;
            text-align: center;
            font-size: 0.95rem;
            color: var(--text-sub);
        }

        .footer-link a {
            color: var(--brand-navy);
            text-decoration: none;
            font-weight: 800;
            border-bottom: 2px solid var(--brand-gold);
            padding-bottom: 2px;
            transition: all 0.3s;
        }

        .footer-link a:hover {
            color: var(--brand-gold);
            border-color: var(--brand-navy);
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <div class="login-side">
            <div class="login-content">
                <div class="brand-logo">
                    <i class="fa fa-graduation-cap"></i> E-Aspirasi
                </div>

                <div class="header-text">
                    <h2>Halo Siswa!</h2>
                    <p>Masukkan identitas Anda untuk mulai melapor.</p>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="alert">
                        <i class="fa fa-triangle-exclamation"></i> <?= htmlspecialchars($error, ENT_QUOTES); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="nis">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" id="nis" class="form-control"
                            maxlength="10" inputmode="numeric"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                            placeholder="Contoh: 12345678" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="password"
                                class="form-control" placeholder="••••••••" required>
                            <i class="fa fa-eye toggle-password" id="eyeIcon"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk Sekarang <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="footer-link">
                    Belum terdaftar di sistem? <a href="form_register.php">Buat Akun</a>
                </div>
            </div>
        </div>

        <div class="visual-side">
            <h1>Suara Anda,<br><span>Masa Depan</span> Sekolah.</h1>
            <p>Platform aspirasi digital untuk mempermudah siswa dalam melaporkan kendala fasilitas demi kenyamanan belajar bersama.</p>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        eyeIcon.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>