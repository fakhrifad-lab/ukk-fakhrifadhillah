<?php
require_once __DIR__ . "/auth_admin.php";
require_once __DIR__ . "/../config/koneksi.php";

header('Content-Type: application/json');

$id = $_GET['id_pelaporan'] ?? '';

if (empty($id)) {
    echo json_encode([]);
    exit;
}

$id = intval($id);

$result = mysqli_query($koneksi, "
    SELECT id_chat, sender, pesan,created_at 
    FROM chat_messages 
    WHERE id_pelaporan = $id 
    ORDER BY created_at ASC
");

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = [
        'id_chat' => $row['id_chat'],
        'sender' => $row['sender'],
        'pesan' => $row['pesan'],
        'created_at' => $row['created_at']
    ];
}

echo json_encode($messages);
?>
