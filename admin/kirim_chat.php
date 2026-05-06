<?php
include __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['id_pelaporan'], $_POST['pesan'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$id = intval($_POST['id_pelaporan']);
$pesan = trim($_POST['pesan']);
$pengirim = isset($_POST['pengirim']) ? $_POST['pengirim'] : 'admin';

// Validate sender
if (!in_array($pengirim, ['admin', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid sender']);
    exit;
}

// Validate that the id_pelaporan exists in input_aspirasi
$check = mysqli_query($koneksi, "SELECT 1 FROM input_aspirasi WHERE id_pelaporan = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'ID pelaporan tidak valid atau tidak ditemukan']);
    exit;
}

$pesan_escaped = mysqli_real_escape_string($koneksi, $pesan);
$pengirim_escaped = mysqli_real_escape_string($koneksi, $pengirim);

$query = mysqli_query($koneksi, "INSERT INTO chat_messages (id_pelaporan, sender, pesan) VALUES ($id, '$pengirim_escaped', '$pesan_escaped')");

if ($query) {
    echo json_encode(['success' => true, 'message' => 'Pesan terkirim']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengirim: ' . mysqli_error($koneksi)]);
}
