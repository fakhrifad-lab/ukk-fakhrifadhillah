<?php
require_once __DIR__ . "/../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = mysqli_real_escape_string($koneksi, $_POST['id_pelaporan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status'] ?? '');
    $feedback = trim($_POST['feedback']);

    // Ambil status sekarang
    $cekStatus = mysqli_query($koneksi, "SELECT status FROM aspirasi WHERE id_pelaporan='$id' LIMIT 1");
    $dataStatus = mysqli_fetch_assoc($cekStatus);
    $statusSaatIni = $dataStatus['status'] ?? 'Menunggu';

    // Kalau sudah selesai, tidak bisa diubah
    if ($statusSaatIni === 'Selesai') {
        $status = 'Selesai';
    } elseif ($status === '') {
        $status = $statusSaatIni;
    }

    // Validasi feedback
    if ($status !== 'Menunggu' && $feedback == "") {
        echo "<script>
            alert('Feedback wajib diisi!');
            window.history.back();
        </script>";
        exit;
    }

    $feedback = mysqli_real_escape_string($koneksi, $feedback);

    // ✅ Update hanya status + feedback
    $query = mysqli_query($koneksi, "
        UPDATE aspirasi 
        SET status='$status', feedback='$feedback' 
        WHERE id_pelaporan='$id'
    ");

    if ($query) {
        header("Location: index.php?page=pengaduan");
        exit;
    } else {
        die("Error: " . mysqli_error($koneksi));
    }
}
