<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

wajibLoginSiswa();

$kolomTanggapanSiswa = mysqli_query($koneksi, "SHOW COLUMNS FROM aspirasi LIKE 'tanggapan_siswa'");
if ($kolomTanggapanSiswa && mysqli_num_rows($kolomTanggapanSiswa) === 0) {
    mysqli_query($koneksi, "ALTER TABLE aspirasi ADD COLUMN tanggapan_siswa TEXT NULL AFTER feedback");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pelaporan'] ?? '');
    $nis = mysqli_real_escape_string($koneksi, siswaNisLogin());
    $tanggapanSiswa = trim($_POST['tanggapan_siswa'] ?? '');

    if ($tanggapanSiswa === '') {
        header('Location: status_aspirasi.php');
        exit;
    }

    $cekData = mysqli_query($koneksi, "SELECT input_aspirasi.id_pelaporan FROM input_aspirasi WHERE id_pelaporan='$id' AND nis='$nis' LIMIT 1");
    if (!$cekData || mysqli_num_rows($cekData) === 0) {
        header('Location: status_aspirasi.php');
        exit;
    }

    $tanggapanSiswa = mysqli_real_escape_string($koneksi, $tanggapanSiswa);
    $query = mysqli_query($koneksi, "UPDATE aspirasi SET tanggapan_siswa='$tanggapanSiswa' WHERE id_pelaporan='$id'");

    if ($query) {
        header('Location: status_aspirasi.php');
        exit;
    }

    die('Error: ' . mysqli_error($koneksi));
}

header('Location: status_aspirasi.php');
exit;
