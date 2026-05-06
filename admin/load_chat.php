<?php
include __DIR__ . '/../config/koneksi.php';

header('Content-Type: text/html; charset=utf-8');

if (!isset($_GET['id_pelaporan']) || empty($_GET['id_pelaporan'])) {
    echo '<div class="text-center text-danger small">Error: ID pelaporan tidak ditemukan</div>';
    exit;
}

$id_pelaporan = intval($_GET['id_pelaporan']);

$query = mysqli_query($koneksi, "SELECT * FROM chat_messages WHERE id_pelaporan = $id_pelaporan ORDER BY created_at ASC");

if (!$query) {
    echo '<div class="text-center text-danger small">Error database: ' . mysqli_error($koneksi) . '</div>';
    exit;
}

if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        $class = ($row['sender'] == 'admin') ? 'chat-admin' : 'chat-siswa';
        echo '<div class="chat-bubble ' . $class . ' shadow-sm">';
        echo htmlspecialchars($row['pesan']);
        echo '<div style="font-size: 0.65rem; opacity: 0.7; margin-top: 4px;">' . date('H:i', strtotime($row['created_at'])) . '</div>';
        echo '</div>';
    }
} else {
    echo '<div class="text-center text-muted small mt-4">Belum ada diskusi.</div>';
}
