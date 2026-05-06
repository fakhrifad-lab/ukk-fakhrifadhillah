<?php

/**
 * PERBAIKAN PATH SISTEM
 * Mencari file auth.php dan koneksi.php secara dinamis
 */

// 1. Cek Auth (Naik 1 level)
$auth_path = __DIR__ . "/../auth.php";

// 2. Cek Koneksi (Mencoba 2 kemungkinan lokasi umum)
$koneksi_path_1 = __DIR__ . "/../config/koneksi.php";    // admin/config/
$koneksi_path_2 = __DIR__ . "/../../config/koneksi.php"; // root/config/

$final_koneksi = "";
if (file_exists($koneksi_path_1)) {
    $final_koneksi = $koneksi_path_1;
} elseif (file_exists($koneksi_path_2)) {
    $final_koneksi = $koneksi_path_2;
}

// Validasi Keamanan
if (!file_exists($auth_path)) {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'>
            <b>Error:</b> File <code>auth.php</code> tidak ditemukan di folder admin.<br>
            Path yang dicari: $auth_path
         </div>");
}

if (empty($final_koneksi)) {
    die("<div style='color:red; font-family:sans-serif; padding:20px;'>
            <b>Error:</b> Folder <code>config/koneksi.php</code> tidak ditemukan.<br>
            Pastikan folder <b>config</b> ada di dalam folder <b>admin</b> atau di luar folder admin.
         </div>");
}

// Import File
require_once $auth_path;
require_once $final_koneksi;

// Query untuk mengambil daftar siswa
// Pastikan variabel $koneksi di koneksi.php namanya sama
$query_siswa = mysqli_query($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC");

if (!$query_siswa) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa Terdaftar | E-Aspirasi</title>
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
            min-height: 100vh;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px 30px;
            margin: -30px -30px 30px -30px;
            border-radius: 0 0 24px 24px;
        }

        .page-title {
            font-weight: 800;
            font-size: 2rem;
            margin: 0 0 10px 0;
        }

        .content-card {
            background: var(--card-bg);
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            margin-top: 20px;
        }

        .card-header-custom {
            padding: 24px 30px;
            border-bottom: 1px solid var(--border);
            background: #fafbfc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            font-size: 1.25rem;
        }

        .table thead th {
            background: #f8fafc;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 16px 30px;
            border-bottom: 2px solid var(--border);
        }

        .table tbody td {
            padding: 18px 30px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        .badge-kelas {
            display: inline-block;
            padding: 6px 14px;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .stat-item {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
            text-align: center;
            max-width: 200px;
            margin-bottom: 20px;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="dashboard-wrapper" style="padding: 30px;">
        <div class="page-header">
            <h1 class="page-title">Daftar Siswa Terdaftar</h1>
            <p class="opacity-75">Kelola data siswa yang telah mendaftar di sistem E-Aspirasi</p>
        </div>

        <div class="stat-item shadow-sm">
            <p class="stat-number"><?php echo mysqli_num_rows($query_siswa); ?></p>
            <p class="text-uppercase small font-weight-bold text-muted mb-0">Total Siswa</p>
        </div>

        <div class="content-card shadow-sm">
            <div class="card-header-custom">
                <h5 class="card-title"><i class="fas fa-users me-2 text-primary"></i>Data Akun Siswa</h5>
            </div>

            <div class="table-responsive">
                <?php if (mysqli_num_rows($query_siswa) > 0): ?>
                    <table class="table table-hover mb-0">
                         <thead>
                             <tr>
                                 <th width="80px">No</th>
                                 <th>NIS</th>
                                 <th>Nama Lengkap</th>
                                 <th>Kelas</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php $no = 1;
                             while ($siswa = mysqli_fetch_assoc($query_siswa)): ?>
                                 <tr>
                                     <td><?php echo $no++; ?></td>
                                     <td><span class="font-weight-bold text-dark"><?php echo htmlspecialchars($siswa['nis']); ?></span></td>
                                     <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                                     <td><span class="badge-kelas"><?php echo htmlspecialchars($siswa['kelas']); ?></span></td>
                                 </tr>
                             <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-user-slash fa-4x mb-3 opacity-25"></i>
                        <h5>Belum Ada Data Siswa</h5>
                        <p>Database siswa masih kosong saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>