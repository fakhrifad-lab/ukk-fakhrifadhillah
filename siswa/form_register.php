<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = mysqli_real_escape_string($koneksi, trim($_POST['nis'] ?? ''));
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
    $kelas = mysqli_real_escape_string($koneksi, trim($_POST['kelas'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($nis === '' || $nama === '' || $kelas === '' || $password === '' || $confirm_password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $cek = mysqli_query($koneksi, "SELECT nis FROM siswa WHERE nis='$nis' LIMIT 1");

        if ($cek && mysqli_num_rows($cek) > 0) {
            $error = 'NIS sudah terdaftar. Silakan login langsung.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = mysqli_query($koneksi, "INSERT INTO siswa (nis, nama, kelas, password) VALUES ('$nis', '$nama', '$kelas', '$password_hash')");

            if ($query) {
                $_SESSION['siswa_login'] = true;
                $_SESSION['siswa_nis'] = $nis;
                $_SESSION['siswa_nama'] = $nama;
                $_SESSION['siswa_kelas'] = $kelas;

                header('Location: index.php');
                exit;
            } else {
                $error = 'Gagal mendaftar. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa | E-Aspirasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0a192f;
            --brand-navy-light: #112240;
            --brand-gold: #f2b84b;
            --brand-gold-hover: #d8a03d;
            --text-main: #1e293b;
            --text-sub: #64748b;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Background diselaraskan dengan dashboard */
            background-color: var(--brand-navy);
            background-image: radial-gradient(circle at 0% 0%, rgba(28, 78, 128, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(242, 184, 75, 0.05) 0%, transparent 50%);
            background-attachment: fixed;
            padding: 40px 20px;
        }

        /* Grid Overlay Dashboard Style */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
            z-index: -1;
        }

        .register-container {
            width: 100%;
            max-width: 550px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            background: #ffffff;
            border: none;
            border-radius: 28px;
            padding: 45px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: var(--brand-navy);
            color: var(--brand-gold);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(10, 25, 47, 0.2);
        }

        .header-text {
            text-align: center;
            margin-bottom: 35px;
        }

        .header-text h2 {
            font-weight: 800;
            color: var(--brand-navy);
            font-size: 1.85rem;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .header-text p {
            color: var(--text-sub);
            font-size: 0.95rem;
        }

        .form-group label {
            font-weight: 700;
            color: var(--brand-navy);
            font-size: 0.8rem;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            height: 52px;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            padding: 0 18px;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            border-color: var(--brand-gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(242, 184, 75, 0.15);
            outline: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: color 0.3s;
            z-index: 5;
        }

        .toggle-password:hover {
            color: var(--brand-navy);
        }

        .btn-register {
            width: 100%;
            height: 55px;
            background: var(--brand-navy);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 15px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-register:hover {
            background: #112240;
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(10, 25, 47, 0.3);
        }

        .alert {
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-left: 5px solid #e11d48;
            background: #fff1f2;
            color: #e11d48;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: var(--text-sub);
            font-size: 0.95rem;
            text-decoration: none;
        }

        .login-link b {
            color: var(--brand-navy);
            font-weight: 800;
            border-bottom: 2px solid var(--brand-gold);
            padding-bottom: 2px;
            transition: all 0.3s;
        }

        .login-link:hover b {
            color: var(--brand-gold);
            border-color: var(--brand-navy);
        }

        /* Datalist Styling Hint */
        ::placeholder {
            color: #cbd5e1;
            opacity: 1;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="register-card">
            <div class="brand-icon">
                <i class="fa fa-user-plus"></i>
            </div>

            <div class="header-text">
                <h2>Daftar Akun</h2>
                <p>Gabung dengan komunitas E-Aspirasi Siswa</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert">
                    <i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 form-group mb-4">
                        <label for="nis">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" id="nis" class="form-control"
                            maxlength="10" inputmode="numeric"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                            placeholder="Contoh: 21221001" required autofocus>
                    </div>
                    <div class="col-md-6 form-group mb-4">
                        <label for="kelas">Kelas</label>
                        <input type="text" name="kelas" id="kelas" class="form-control"
                            list="daftarKelas" placeholder="Pilih atau Ketik" required>
                        <datalist id="daftarKelas">
                            <option value="X PPLG">
                            <option value="XI TJKT">
                            <option value="XII RPL">
                            <option value="X TKJ">
                        </datalist>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control"
                        placeholder="Masukkan nama sesuai data sekolah" required>
                </div>

                <div class="form-group mb-4">
                    <label for="password">Kata Sandi Baru</label>
                    <div class="password-container">
                        <input type="password" name="password" id="password"
                            class="form-control" placeholder="Min. 6 karakter" required>
                        <i class="fa fa-eye toggle-password" onclick="togglePass('password', this)"></i>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="confirm_password">Ulangi Kata Sandi</label>
                    <div class="password-container">
                        <input type="password" name="confirm_password" id="confirm_password"
                            class="form-control" placeholder="Pastikan sandi sama" required>
                        <i class="fa fa-eye toggle-password" onclick="togglePass('confirm_password', this)"></i>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    Buat Akun Sekarang <i class="fa fa-arrow-right-long"></i>
                </button>
            </form>

            <a href="login.php" class="login-link">
                Sudah memiliki akun? <b>Masuk di sini</b>
            </a>
        </div>
    </div>

    <script>
        function togglePass(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {d
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>

</html>