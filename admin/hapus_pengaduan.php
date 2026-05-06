<?php
require_once __DIR__ . "/../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pelaporan']);

    // Get photo filename before deleting
    $get_photo = mysqli_query($koneksi, "SELECT foto FROM input_aspirasi WHERE id_pelaporan='$id' LIMIT 1");
    $photo_data = mysqli_fetch_assoc($get_photo);
    $photo_file = $photo_data['foto'] ?? '';

    // Begin transaction
    mysqli_begin_transaction($koneksi);

    try {
        // Delete from aspirasi table first (child table)
        $delete_aspirasi = mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id_pelaporan='$id'");

        // Delete from input_aspirasi table (parent table)
        $delete_input = mysqli_query($koneksi, "DELETE FROM input_aspirasi WHERE id_pelaporan='$id'");

        if ($delete_aspirasi && $delete_input) {
            mysqli_commit($koneksi);

            // Delete photo file if exists and not default
            if ($photo_file && $photo_file != 'default.png') {
                $photo_path = __DIR__ . "/../assets/img/aspirasi/" . $photo_file;
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            }

            header("Location: index.php?page=pengaduan&success=deleted");
            exit;
        } else {
            throw new Exception(mysqli_error($koneksi));
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        die("Error: " . $e->getMessage());
    }
}