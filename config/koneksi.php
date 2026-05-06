<?php
date_default_timezone_set('Asia/Jakarta');
$koneksi = mysqli_connect("localhost", "root", "", "pengaduan_db");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Pastikan kolom password ada di tabel siswa
$checkPasswordColumn = mysqli_query($koneksi, "SHOW COLUMNS FROM siswa LIKE 'password'");
if (mysqli_num_rows($checkPasswordColumn) == 0) {
    mysqli_query($koneksi, "ALTER TABLE siswa ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT ''");
}

// Buat tabel chat_messages jika belum ada
$checkChatTable = mysqli_query($koneksi, "SHOW TABLES LIKE 'chat_messages'");
if (mysqli_num_rows($checkChatTable) == 0) {
    $createChatTable = "
        CREATE TABLE chat_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_pelaporan INT NOT NULL,
            sender ENUM('admin', 'siswa') NOT NULL,
            pesan TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi(id_pelaporan) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    mysqli_query($koneksi, $createChatTable);
}

require_once __DIR__ . '/no_cache.php';
?>
