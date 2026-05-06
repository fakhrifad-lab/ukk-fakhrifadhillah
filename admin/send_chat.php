<?php
require_once __DIR__ . "/../auth_admin.php";
require_once __DIR__ . "/../config/koneksi.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id_pelaporan = $_POST['id_pelaporan'] ?? '';
$pesan = trim($_POST['pesan'] ?? '');

if (empty($id_pelaporan) || empty($pesan)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$id_pelaporan = intval($id_pelaporan);
$pesan_esc = mysqli_real_escape_string($koneksi, $pesan);

// Insert message as admin
$query = mysqli_query($koneksi, "
    INSERT INTO chat_messages (id_pelaporan, sender, pesan) 
    VALUES ($id_pelaporan, 'admin', '$pesan_esc')
");

if ($query) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan']);
}
?>
