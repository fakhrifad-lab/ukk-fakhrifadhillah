<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Mencegah caching agar tidak bisa kembali ke halaman admin setelah logout lewat tombol back browser
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

// Cek apakah session username dan status login sudah ada
if (!isset($_SESSION['username']) || !isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
    
    // Trik agar redirect selalu tepat ke login_admin.php di folder admin
    // Meskipun auth.php dipanggil dari folder views atau folder lainnya
    if (file_exists("login_admin.php")) {
        header("Location: login_admin.php");
    } else {
        header("Location: ../login_admin.php");
    }
    exit();
}