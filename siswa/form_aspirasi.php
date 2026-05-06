<?php
require_once __DIR__ . "/auth.php";
wajibLoginSiswa();
require_once "../config/koneksi.php";

$prefillNama = siswaNamaLogin();
$prefillNis = siswaNisLogin();
$prefillKelas = siswaKelasLogin();

// FITUR 1: Fetch Kelas Otomatis via AJAX
if (isset($_GET['get_kelas']) && isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($koneksi, $_GET['nis']);
    $result = mysqli_query($koneksi, "SELECT kelas FROM siswa WHERE nis='$nis' LIMIT 1");

    header('Content-Type: application/json');

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode([
            'status' => 'success',
            'kelas' => $data['kelas']
        ]);
    } else {
        echo json_encode([
            'status' => 'not_found',
            'kelas' => ''
        ]);
    }
    exit;
}

// Mengambil data kategori untuk dropdown
$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
if (!$query_kategori) {
    die("Query kategori gagal: " . mysqli_error($koneksi));
}

// FITUR 2: Proses Submit Form
if (isset($_POST['tombol'])) {
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    date_default_timezone_set('Asia/Jakarta');
    $tgl = date("Y-m-d H:i:s");

    /* --- LOGIKA UPLOAD FOTO --- */
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    $foto_baru = date('dmYHis') . '_' . $foto;
    $path = "../assets/img/aspirasi/" . $foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        // Simpan data siswa jika belum ada
        $cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
        if (mysqli_num_rows($cek) == 0) {
            mysqli_query($koneksi, "INSERT INTO siswa (nis,nama,kelas) VALUES ('$nis','$nama','$kelas')");
        } else {
            mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE nis='$nis'");
        }

        // Simpan aspirasi
        $input = mysqli_query($koneksi, "INSERT INTO input_aspirasi 
            (nis,id_kategori,lokasi,ket,foto,tgl_input) 
            VALUES ('$nis','$id_kategori','$lokasi','$keterangan','$foto_baru','$tgl')");

        if ($input) {
            $id_pelaporan = mysqli_insert_id($koneksi);
            $aspirasi = mysqli_query($koneksi, "INSERT INTO aspirasi (id_pelaporan,status,id_kategori) 
                        VALUES ('$id_pelaporan','Menunggu','$id_kategori')");

            if ($aspirasi) {
                $_SESSION['siswa_login'] = true;
                $_SESSION['siswa_nis'] = $nis;
                $_SESSION['siswa_nama'] = $nama;
                $_SESSION['siswa_kelas'] = $kelas;
                header('Location: status_aspirasi.php');
                exit;
            }
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi | E-Reporting 2026</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-navy: #0a192f;
            --brand-navy-light: #112240;
            --brand-gold: #f2b84b;
            --brand-gold-hover: #d8a03d;
            --bg-soft: #f8fafc;
        }

        body {
            background-color: var(--brand-navy);
            background-image: radial-gradient(circle at 0% 0%, rgba(28, 78, 128, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(242, 184, 75, 0.05) 0%, transparent 50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        /* Grid Overlay agar sama dengan Dashboard */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
            z-index: -1;
        }

        .card-custom {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
            background: #ffffff;
            width: 100%;
            max-width: 1100px;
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

        .card-header-gradient {
            background: var(--brand-navy);
            padding: 50px 40px;
            text-align: center;
            color: white;
            position: relative;
            border-bottom: 4px solid var(--brand-gold);
        }

        .card-header-gradient i {
            font-size: 40px;
            margin-bottom: 20px;
            background: rgba(242, 184, 75, 0.2);
            color: var(--brand-gold);
            width: 85px;
            height: 85px;
            line-height: 85px;
            border-radius: 22px;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-header-gradient h4 {
            font-weight: 800;
            font-size: 2.2rem;
            margin: 0;
            letter-spacing: -0.03em;
        }

        .card-header-gradient p {
            color: rgba(255, 255, 255, 0.7);
            margin-top: 10px;
        }

        .card-body {
            padding: 50px;
            background: #fff;
        }

        .form-section {
            background: var(--bg-soft);
            border: 1.5px solid #e2e8f0;
            border-radius: 25px;
            padding: 35px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            border-color: var(--brand-gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--brand-navy);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label {
            font-weight: 700;
            color: var(--brand-navy);
            font-size: 0.85rem;
            margin-bottom: 10px;
            display: block;
        }

        .form-control,
        .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 0.95rem;
            background-color: #fff;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--brand-gold);
            box-shadow: 0 0 0 4px rgba(242, 184, 75, 0.15);
        }

        #preview {
            display: none;
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 18px;
            margin-top: 20px;
            border: 3px solid #e2e8f0;
        }

        .btn-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 40px;
        }

        .btn-submit {
            background: var(--brand-navy);
            border: none;
            border-radius: 18px;
            padding: 18px;
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--brand-gold);
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(10, 25, 47, 0.2);
        }

        .btn-submit:hover {
            background: var(--brand-navy-light);
            transform: translateY(-3px);
            color: #fff;
        }

        .btn-back {
            background: #e2e8f0;
            border: none;
            border-radius: 18px;
            padding: 18px;
            font-weight: 700;
            color: var(--brand-navy);
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #cbd5e1;
            color: #000;
        }

        .form-hint {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 992px) {
            .btn-container {
                grid-template-columns: 1fr;
            }

            .card-body {
                padding: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="card-custom">
        <div class="card-header-gradient">
            <i class="fa-solid fa-paper-plane"></i>
            <h4>Kirim Laporan & Aspirasi</h4>
            <p>Suara Anda adalah langkah awal menuju perubahan yang lebih baik</p>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fa-solid fa-id-card text-gold" style="color: var(--brand-gold);"></i>
                                Identitas Pelapor
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($prefillNama, ENT_QUOTES); ?>" <?= $prefillNama !== '' ? 'readonly' : ''; ?> required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIS</label>
                                    <input type="text" name="nis" id="nis" class="form-control" maxlength="10" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" value="<?= htmlspecialchars($prefillNis, ENT_QUOTES); ?>" <?= $prefillNis !== '' ? 'readonly' : ''; ?> required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" name="kelas" id="kelas" class="form-control" list="daftarKelas" value="<?= htmlspecialchars($prefillKelas, ENT_QUOTES); ?>" <?= $prefillKelas !== '' ? 'readonly' : ''; ?> required>
                                <datalist id="daftarKelas">
                                    <option value="X PPLG">
                                    <option value="XI TJKT">
                                    <option value="XII RPL">
                                    <option value="X TKJ">
                                </datalist>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori Laporan</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    <?php while ($data = mysqli_fetch_assoc($query_kategori)) { ?>
                                        <option value="<?= $data['id_kategori']; ?>">
                                            <?= $data['ket_kategori']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Lokasi Kejadian</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Kantin, Toilet Lt. 2" required>
                            </div>

                            <div id="kelasHint" class="form-hint">
                                <i class="fa-solid fa-circle-info"></i> Data identitas terisi otomatis berdasarkan akun login.
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fa-solid fa-file-pen" style="color: var(--brand-gold);"></i>
                                Rincian Laporan
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keterangan / Keluhan</label>
                                <textarea name="keterangan" class="form-control" rows="5" placeholder="Ceritakan detail masalah yang Anda temukan..." required></textarea>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Lampiran Foto Bukti</label>
                                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this)" required>
                                <img id="preview" alt="Pratinjau Gambar">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" name="tombol" class="btn-submit">
                        <i class="fa-solid fa-paper-plane me-2"></i> Kirim Laporan Sekarang
                    </button>
                    <a href="index.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left me-2"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        const nisInput = document.getElementById('nis');
        const kelasInput = document.getElementById('kelas');
        const kelasHint = document.getElementById('kelasHint');

        nisInput.addEventListener('change', async function() {
            const nis = this.value.trim();
            if (!nis) return;

            kelasHint.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memvalidasi NIS...';

            try {
                const response = await fetch(`form_aspirasi.php?get_kelas=1&nis=${encodeURIComponent(nis)}`);
                const result = await response.json();

                if (result.status === 'success' && result.kelas) {
                    kelasInput.value = result.kelas;
                    kelasHint.innerHTML = '<i class="fa-solid fa-circle-check text-success"></i> Data ditemukan secara otomatis.';
                } else {
                    kelasHint.innerHTML = '<i class="fa-solid fa-circle-exclamation text-warning"></i> NIS baru, silakan isi kelas manual.';
                }
            } catch (error) {
                kelasHint.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-danger"></i> Gagal memuat data kelas.';
            }
        });
    </script>
</body>

</html>