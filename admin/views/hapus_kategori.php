<?php
require_once('../config/koneksi.php');

$id = $_GET['id'];

// hapus aspirasi yang memakai kategori ini
mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id_kategori='$id'");

// hapus kategori
$query = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

if ($query) {

    echo "
<script>
Swal.fire({
icon: 'success',
title: 'Berhasil!',
text: 'kategori berhasil dihapus',
confirmButtonColor: '#3085d6'
}).then(() => {
window.location='index.php?page=kategori';
});
</script>
";
} else {

    echo "
<script>
Swal.fire({
icon: 'error',
title: 'Gagal!',
text: 'kategori gagal dihapus',
confirmButtonColor: '#d33'
}).then(() => {
window.location='index.php?page=kategori';
});
</script>
";
}
?>