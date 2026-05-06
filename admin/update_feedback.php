<?php
require_once __DIR__ . "/../auth_admin.php";
require_once __DIR__ . "/../config/koneksi.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id_pelaporan = $_POST['id_pelaporan'] ?? '';
$feedback = trim($_POST['feedback'] ?? '');

if (empty($id_pelaporan) || empty($feedback)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$id_pelaporan = intval($id_pelaporan);
$feedback_esc = mysqli_real_escape_string($koneksi, $feedback);

// Update feedback
$query = mysqli_query($koneksi, "UPDATE aspirasi SET feedback='$feedback_esc' WHERE id_pelaporan=$id_pelaporan");

if ($query) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan']);
}
?>