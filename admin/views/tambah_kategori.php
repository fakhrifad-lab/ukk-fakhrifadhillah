<?php
include('../config/koneksi.php');
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8f9fc;
    }

    .form-container {
        max-width: 600px;
        margin-top: 50px;
    }

    .card-add {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 20px 40px rgba(78, 115, 223, 0.08);
        overflow: hidden;
    }

    .card-add-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        padding: 40px 20px;
        text-align: center;
        color: white;
    }

    .icon-circle {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.8rem;
        backdrop-filter: blur(5px);
    }

    .form-label-custom {
        font-weight: 700;
        color: #4e73df;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-bottom: 12px;
        display: block;
    }

    .input-custom {
        border: 2px solid #edf2f7;
        border-radius: 16px;
        padding: 15px 20px;
        height: auto;
        font-weight: 600;
        color: #2d3748;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8fafc;
    }

    .input-custom:focus {
        border-color: #4e73df;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
        transform: translateY(-2px);
    }

    .btn-save-new {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border: none;
        border-radius: 16px;
        padding: 14px 30px;
        font-weight: 700;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(78, 115, 223, 0.2);
    }

    .btn-save-new:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(78, 115, 223, 0.3);
        filter: brightness(1.1);
    }

    .btn-back {
        background: #ffffff;
        color: #94a3b8;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        padding: 14px 30px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
    }
</style>

<div class="container form-container mb-5">

    <div class="card-add animate__animated animate__fadeInUp">

        <div class="card-add-header">
            <div class="icon-circle animate__animated animate__bounceIn animate__delay-1s">
                <i class="fa fa-folder-plus"></i>
            </div>
            <h4 class="font-weight-bold mb-1">Tambah Kategori</h4>
            <p class="text-white-50 small mb-0">Klasifikasikan jenis pengaduan siswa</p>
        </div>

        <div class="card-body p-4 p-md-5">
            <form method="post" action="">

                <div class="form-group mb-4">
                    <label class="form-label-custom">Nama Kategori</label>
                    <input
                        type="text"
                        name="ket_kategori"
                        class="form-control input-custom"
                        placeholder="Contoh: Infrastruktur, Layanan, atau Sarana..."
                        autocomplete="off"
                        required>
                </div>

                <div class="row pt-3">
                    <div class="col-6">
                        <a href="?page=kategori" class="btn btn-block btn-back">
                            <i class="fa fa-arrow-left mr-2"></i> Kembali
                        </a>
                    </div>
                    <div class="col-6">
                        <button name="tombol" type="submit" class="btn btn-block btn-save-new">
                            <i class="fa fa-paper-plane mr-2"></i> Simpan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if (isset($_POST['tombol'])) {
    $ket = mysqli_real_escape_string($koneksi, $_POST['ket_kategori']);

    $insert = mysqli_query($koneksi, "INSERT INTO kategori(ket_kategori) VALUES('$ket')");

    if ($insert) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Kategori baru telah ditambahkan ke sistem.',
            confirmButtonColor: '#4e73df',
            timer: 2000,
            timerProgressBar: true
        }).then(() => {
            window.location='?page=kategori';
        });
        </script>";
    } else {
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: 'Pastikan data yang dimasukkan benar.',
            confirmButtonColor: '#e74a3b'
        });
        </script>";
    }
}
?>
