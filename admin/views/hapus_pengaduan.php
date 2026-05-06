<?php
require_once('../config/koneksi.php');

$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';
$query = false;

if ($id !== '') {
    mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id_pelaporan='$id'");
    $query = mysqli_query($koneksi, "DELETE FROM input_aspirasi WHERE id_pelaporan='$id'");
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if ($query) {
    echo "
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Pengaduan berhasil dihapus.',
        confirmButtonColor: '#3085d6'
    }).then(() => {
        window.location='index.php?page=pengaduan';
    });
    </script>
    ";
} else {
    echo "
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Pengaduan gagal dihapus.',
        confirmButtonColor: '#d33'
    }).then(() => {
        window.location='index.php?page=pengaduan';
    });
    </script>
    ";
}
?>
