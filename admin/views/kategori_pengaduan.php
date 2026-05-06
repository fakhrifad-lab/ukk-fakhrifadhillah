<?php
include('../config/koneksi.php');

// Ambil data kategori
$data = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");
$total_kategori = mysqli_num_rows($data);
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<style>
    :root {
        --primary-grad: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        --glass-white: rgba(255, 255, 255, 0.9);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8f9fc;
    }

    /* HEADER STYLE */
    .page-title {
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -0.5px;
    }

    /* CARD KATEGORI STYLE */
    .kat-item {
        background: white;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .kat-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(78, 115, 223, 0.15);
        border-color: #4e73df;
    }

    .kat-icon-box {
        width: 55px;
        height: 55px;
        background: #f1f5f9;
        color: #4e73df;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        font-size: 1.5rem;
        transition: 0.3s;
    }

    .kat-item:hover .kat-icon-box {
        background: var(--primary-grad);
        color: white;
        transform: rotate(-10deg);
    }

    /* ACTION BUTTONS */
    .btn-action-group {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }

    .btn-circle-edit {
        background: #eef2ff;
        color: #3157c8;
        min-width: 110px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-weight: 700;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: inset 0 0 0 1px #c7d2fe;
    }

    .btn-circle-edit:hover {
        color: white;
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 10px 18px rgba(78, 115, 223, 0.22);
    }

    /* FLOATING BUTTON TAMBAH */
    .btn-add-floating {
        background: var(--primary-grad);
        color: white;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(78, 115, 223, 0.3);
        transition: 0.3s;
        text-decoration: none;
    }

    .btn-add-floating:hover {
        color: white;
        transform: scale(1.05);
        box-shadow: 0 15px 25px rgba(78, 115, 223, 0.4);
    }

    .stat-badge {
        background: #eef2ff;
        color: #4e73df;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.8rem;
    }
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeInDown">
        <div>
            <h2 class="page-title mb-1">Pengaturan Kategori</h2>
            <span class="stat-badge">
                <i class="fa fa-layer-group mr-1"></i> <?= $total_kategori; ?> Kategori Terdaftar
            </span>
        </div>
        <a href="?page=tambah_kategori" class="btn-add-floating">
            <i class="fa fa-plus-circle mr-2"></i> Tambah Kategori
        </a>
    </div>

    <div class="row">
        <?php
        $delay = 0;
        foreach ($data as $kategori) {
            $delay += 0.05;
        ?>
            <div class="col-xl-3 col-lg-4 col-md-6 animate__animated animate__zoomIn" style="animation-delay: <?= $delay; ?>s">
                <div class="kat-item">
                    <div class="btn-action-group">
                        <a href="?page=edit_kategori&id=<?= $kategori['id_kategori'] ?>" class="btn-circle-edit" title="Edit">
                            <i class="fa fa-pen-nib"></i>
                            <span>Edit</span>
                        </a>
                    </div>

                    <div class="kat-icon-box mb-3 shadow-sm">
                        <i class="fa fa-bookmark"></i>
                    </div>

                    <h5 class="font-weight-bold text-dark mb-1"><?= $kategori['ket_kategori'] ?></h5>
                    <p class="text-muted small mb-0">ID Kategori: #KAT-0<?= $kategori['id_kategori'] ?></p>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="text-xs text-uppercase font-weight-bold text-gray-400">Status Aktif</span>
                        <i class="fa fa-check-circle text-success"></i>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

