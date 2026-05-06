<?php
include('../config/koneksi.php');

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$pilih = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$kategori = mysqli_fetch_array($pilih);

// Jika ID tidak ditemukan
if (!$kategori) {
    echo "<script>window.location='?page=kategori';</script>";
    exit;
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<style>
    :root {
        --edit-primary: #3157c8;
        --edit-primary-dark: #224abe;
        --edit-success: #1cc88a;
        --edit-danger: #ef4444;
        --edit-surface: #ffffff;
        --edit-muted: #64748b;
        --edit-border: #e2e8f0;
        --edit-soft: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: radial-gradient(circle at top left, rgba(78, 115, 223, 0.08), transparent 25%),
            #f8fbff;
    }

    .card-edit {
        border: none;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: 1px solid var(--edit-border);
    }

    .card-edit-header {
        background: linear-gradient(135deg, var(--edit-primary) 0%, var(--edit-primary-dark) 100%);
        padding: 40px;
        color: white;
        position: relative;
    }

    /* Dekorasi Lingkaran */
    .card-edit-header::after {
        content: "";
        position: absolute;
        right: -30px;
        top: -30px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    .edit-body {
        padding: 40px;
    }

    .form-panel {
        background: white;
        border: 1px solid var(--edit-border);
        border-radius: 20px;
        padding: 30px;
        height: 100%;
    }

    .info-card {
        background: var(--edit-soft);
        border: 1px solid var(--edit-border);
        border-radius: 20px;
        padding: 30px;
    }

    .form-label-custom {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .input-custom {
        border: 2px solid var(--edit-border);
        border-radius: 14px;
        padding: 12px 18px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .input-custom:focus {
        border-color: var(--edit-primary);
        box-shadow: 0 0 0 4px rgba(49, 87, 200, 0.1);
    }

    .info-item {
        background: white;
        border: 1px solid var(--edit-border);
        border-radius: 14px;
        padding: 15px;
        margin-bottom: 12px;
    }

    .btn-custom {
        border-radius: 14px;
        padding: 12px 24px;
        font-weight: 700;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
    }

    .btn-save {
        background: var(--edit-success);
        color: white;
        box-shadow: 0 8px 20px rgba(28, 200, 138, 0.25);
    }

    .btn-save:hover {
        background: #17ab76;
        transform: translateY(-2px);
        color: white;
    }

    .btn-delete {
        background: #fff1f2;
        color: var(--edit-danger);
    }

    .btn-delete:hover {
        background: var(--edit-danger);
        color: white;
    }

    .btn-back {
        background: #f1f5f9;
        color: #64748b;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #1e293b;
        text-decoration: none;
    }

    .danger-box {
        background: #fff5f5;
        border-radius: 14px;
        padding: 15px;
        font-size: 0.85rem;
        color: #991b1b;
        margin-top: 20px;
        border-left: 4px solid #ef4444;
    }

    @media (max-width: 768px) {
        .edit-body {
            padding: 20px;
        }

        .action-bar {
            flex-direction: column;
        }

        .action-right {
            width: 100%;
            flex-direction: column;
        }

        .btn-custom {
            width: 100%;
        }
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card-edit animate__animated animate__fadeIn">
                <div class="card-edit-header">
                    <div class="d-md-flex justify-content-between align-items-center">
                        <div>
                            <div class="header-icon">
                                <i class="fa fa-tag text-white"></i>
                            </div>
                            <h3 class="font-weight-bold mb-1">Edit Kategori</h3>
                            <p class="mb-0 opacity-75">Modifikasi label kategori untuk pengarsipan data yang lebih akurat.</p>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <span class="badge badge-pill py-2 px-3" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3)">
                                ID: #KAT-<?= $kategori['id_kategori'] ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="edit-body">
                    <form method="post" action="">
                        <div class="row">
                            <div class="col-lg-7 mb-4 mb-lg-0">
                                <div class="form-panel">
                                    <h5 class="font-weight-bold mb-4" style="color: #0f172a;">Detail Kategori</h5>

                                    <div class="form-group">
                                        <label class="form-label-custom">
                                            <i class="fa fa-pencil-alt mr-2 text-primary"></i> Nama Kategori
                                        </label>
                                        <input
                                            type="text"
                                            name="ket_kategori"
                                            class="form-control input-custom"
                                            value="<?= htmlspecialchars($kategori['ket_kategori']) ?>"
                                            placeholder="Contoh: Sarana Prasarana"
                                            required
                                            autocomplete="off">
                                        <p class="small text-muted mt-3 mb-0">
                                            * Perubahan nama akan langsung berdampak pada seluruh laporan yang menggunakan kategori ini.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="info-card">
                                    <h6 class="font-weight-bold mb-3" style="color: #0f172a;">Status & Informasi</h6>
                                    <div class="info-item">
                                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 10px;">Status Sistem</small>
                                        <span class="font-weight-bold text-success"><i class="fa fa-check-circle mr-1"></i> Terhubung</span>
                                    </div>
                                    <div class="info-item">
                                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 10px;">Nama Awal</small>
                                        <span class="font-weight-bold"><?= htmlspecialchars($kategori['ket_kategori']) ?></span>
                                    </div>

                                    <div class="danger-box">
                                        <i class="fa fa-exclamation-triangle mr-1"></i> Hapus kategori hanya jika sudah tidak digunakan dalam pengaduan manapun.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4" style="border-top: 1px solid var(--edit-border);">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 action-bar">
                            <a href="?page=kategori" class="btn-custom btn-back">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>
                            <div class="d-flex gap-2 action-right">
                                <button type="button" class="btn-custom btn-delete" onclick="hapusKategori('<?= htmlspecialchars($kategori['ket_kategori'], ENT_QUOTES) ?>', <?= $kategori['id_kategori'] ?>)">
                                    <i class="fa fa-trash-alt"></i> Hapus
                                </button>
                                <button name="tombol" type="submit" class="btn-custom btn-save">
                                    <i class="fa fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function hapusKategori(nama, id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: "Hapus kategori <b>" + nama + "</b>?<br><small class='text-muted'>Data yang dihapus tidak dapat dikembalikan.</small>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'border-radius-20'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?page=hapus_kategori&id=' + id;
            }
        });
    }
</script>

<?php
if (isset($_POST['tombol'])) {
    $ket = mysqli_real_escape_string($koneksi, $_POST['ket_kategori']);
    $update = mysqli_query($koneksi, "UPDATE kategori SET ket_kategori='$ket' WHERE id_kategori='$id'");

    if ($update) {
        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Nama kategori diperbarui menjadi $ket',
            confirmButtonColor: '#3157c8'
        }).then(() => {
            window.location='?page=kategori';
        });
        </script>";
    } else {
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Terjadi kesalahan sistem.',
            confirmButtonColor: '#ef4444'
        });
        </script>";
    }
}
?>