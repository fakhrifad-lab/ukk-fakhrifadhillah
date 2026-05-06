<?php
require_once __DIR__ . "/auth_admin.php";
require_once __DIR__ . "/../config/koneksi.php";

header('Content-Type: application/json');

$id = $_GET['id_pelaporan'] ?? '';

if (empty($id)) {
    echo json_encode(['feedback' => '', 'tanggapan_siswa' => '']);
    exit;
}

$id = intval($id);

$result = mysqli_query($koneksi, "
    SELECT feedback, tanggapan_siswa 
    FROM aspirasi 
    WHERE id_pelaporan = $id 
    LIMIT 1
");

$row = mysqli_fetch_assoc($result);

echo json_encode([
    'feedback' => $row['feedback'] ?? '',
    'tanggapan_siswa' => $row['tanggapan_siswa'] ?? ''
]);
?>