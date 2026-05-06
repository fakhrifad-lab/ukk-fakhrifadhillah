<?php
include "../config/koneksi.php";

date_default_timezone_set('Asia/Jakarta'); // WAJIB

$nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
$id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
$lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
$ket = mysqli_real_escape_string($koneksi, $_POST['ket']);

// PAKSA JAM DARI PHP
$jam_sekarang = date("Y-m-d H:i:s");

// INPUT KE DATABASE (Jangan pakai NOW(), pakai variabel $jam_sekarang)
$query_input = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, tgl_input) 
                VALUES ('$nis', '$id_kategori', '$lokasi', '$ket', '$jam_sekarang')";

if (mysqli_query($koneksi, $query_input)) {
    $id_pelaporan = mysqli_insert_id($koneksi);

    // Input ke tabel status aspirasi
    mysqli_query($koneksi, "INSERT INTO aspirasi (id_pelaporan, status, id_kategori) 
                            VALUES ('$id_pelaporan', 'Menunggu', '$id_kategori')");

    echo "<script>
    alert('Aspirasi berhasil dikirim!');
    window.location='index.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
