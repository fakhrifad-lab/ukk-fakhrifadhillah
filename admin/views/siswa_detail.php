<?php

/**
 * PERBAIKAN PATH & NAMA FILE
 */

// 1. Sesuaikan ke auth.php (bukan auth_admin.php)
$auth_path = __DIR__ . "/../auth.php";

// 2. Cek Koneksi di dua lokasi (admin/config atau root/config)
$koneksi_path_1 = __DIR__ . "/../config/koneksi.php";
$koneksi_path_2 = __DIR__ . "/../../config/koneksi.php";

$final_koneksi = "";
if (file_exists($koneksi_path_1)) {
    $final_koneksi = $koneksi_path_1;
} elseif (file_exists($koneksi_path_2)) {
    $final_koneksi = $koneksi_path_2;
}

// Validasi Keberadaan File
if (!file_exists($auth_path)) {
    die("Error: File <b>auth.php</b> tidak ditemukan di folder admin.");
}
if (empty($final_koneksi)) {
    die("Error: File <b>koneksi.php</b> tidak ditemukan. Periksa folder config Anda.");
}

require_once $auth_path;
require_once $final_koneksi;

// Ambil NIS dari parameter
$nis = $_GET['nis'] ?? '';

if (empty($nis)) {
    echo "<script>window.location.href='?page=siswa_list';</script>";
    exit;
}

// Escape NIS untuk query
$nis = mysqli_real_escape_string($koneksi, $nis);

// Ambil data siswa
$query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis' LIMIT 1");
if (!$query_siswa || mysqli_num_rows($query_siswa) == 0) {
    die("Siswa tidak ditemukan.");
}
$data_siswa = mysqli_fetch_assoc($query_siswa);

// Ambil aspirasi siswa
$query_aspirasi = mysqli_query($koneksi, "
    SELECT 
        ia.id_pelaporan,
        ia.tgl_input,
        k.ket_kategori,
        ia.lokasi,
        ia.ket,
        ia.foto,
        COALESCE(a.status, 'Menunggu') as status,
        COALESCE(a.feedback, 'Belum ada tanggapan') as feedback
    FROM input_aspirasi ia
    LEFT JOIN kategori k ON k.id_kategori = ia.id_kategori
    LEFT JOIN aspirasi a ON a.id_pelaporan = ia.id_pelaporan
    WHERE ia.nis = '$nis'
    ORDER BY ia.tgl_input DESC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa: <?php echo htmlspecialchars($data_siswa['nama']); ?> | E-Aspirasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #224abe;
            --bg: #f8f9fc;
            --card-bg: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px 30px;
            margin: -30px -30px 30px -30px;
            border-radius: 0 0 24px 24px;
        }

        .student-info-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 24px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            margin-top: -10px;
        }

        .student-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(78, 115, 223, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .badge-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .badge-proses {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-selesai {
            background: #d4edda;
            color: #155724;
        }

        .back-button {
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .back-button:hover {
            color: #f0f0f0;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid" style="padding: 30px;">
        <div class="page-header shadow">
            <a href="?page=siswa_list" class="back-button">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <h1 class="h3 font-weight-bold">Profil & Riwayat Siswa</h1>
            <p class="mb-0 opacity-75">Detail informasi dan aspirasi yang dikirimkan oleh siswa</p>
        </div>

        <div class="student-info-card shadow-sm">
            <div class="student-avatar border border-primary">
                <?php echo strtoupper(substr($data_siswa['nama'], 0, 2)); ?>
            </div>
            <div class="student-details">
                <h4 class="mb-1 font-weight-bold text-dark"><?php echo htmlspecialchars($data_siswa['nama']); ?></h4>
                <p class="text-muted mb-0">
                    <span class="badge badge-primary px-3 py-2">NIS: <?php echo htmlspecialchars($data_siswa['nis']); ?></span>
                    <span class="badge badge-info px-3 py-2 ml-2">Kelas: <?php echo htmlspecialchars($data_siswa['kelas']); ?></span>
                </p>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Daftar Laporan Aspirasi</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <?php if (mysqli_num_rows($query_aspirasi) > 0): ?>
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">No</th>
                                    <th class="border-0">Tanggal</th>
                                    <th class="border-0">Kategori</th>
                                    <th class="border-0">Lokasi</th>
                                    <th class="border-0 text-center">Status</th>
                                    <th class="border-0 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                while ($asp = mysqli_fetch_assoc($query_aspirasi)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d M Y', strtotime($asp['tgl_input'])); ?></td>
                                        <td><?php echo htmlspecialchars($asp['ket_kategori'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($asp['lokasi'] ?? '-'); ?></td>
                                        <td class="text-center">
                                            <?php
                                            $status = $asp['status'];
                                            $badgeClass = 'badge-menunggu';
                                            if ($status == 'Proses') $badgeClass = 'badge-proses';
                                            elseif ($status == 'Selesai') $badgeClass = 'badge-selesai';
                                            ?>
                                            <span class="badge-status <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="?page=pengaduan&action=detail&id=<?php echo $asp['id_pelaporan']; ?>" class="btn btn-sm btn-primary px-3 shadow-sm">
                                                <i class="fas fa-search mr-1"></i> Periksa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-light mb-3"></i>
                            <h6 class="text-muted">Siswa ini belum pernah mengirimkan laporan.</h6>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>