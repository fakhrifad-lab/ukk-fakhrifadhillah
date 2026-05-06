<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

wajibLoginSiswa();

$nisLogin = mysqli_real_escape_string($koneksi, siswaNisLogin());

$data = mysqli_query($koneksi, "
    SELECT 
        input_aspirasi.id_pelaporan,
        input_aspirasi.nis, 
        kategori.ket_kategori, 
        input_aspirasi.lokasi, 
        input_aspirasi.ket, 
        input_aspirasi.foto,
        input_aspirasi.tgl_input, 
        COALESCE(aspirasi.status,'Menunggu') AS status,
        COALESCE(aspirasi.feedback,'Belum ada tanggapan dari tim sarana.') AS feedback
    FROM input_aspirasi
    JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
    LEFT JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
    WHERE input_aspirasi.nis = '$nisLogin'
    ORDER BY input_aspirasi.id_pelaporan DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi | E-Aspirasi</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        :root {
            --brand-navy: #123456;
            --brand-blue: #1f6f8b;
            --brand-cyan: #4fb0c6;
            --brand-gold: #f2b84b;
            --surface: rgba(255, 255, 255, 0.9);
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            color: #f8fafc;
            padding-top: 30px;
        }

        /* Navigasi Atas */
        .top-nav {
            margin-bottom: 20px;
        }

        .btn-back-top {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back-top:hover {
            background: var(--brand-gold);
            color: var(--brand-navy);
            transform: translateX(-5px);
        }

        .page-header {
            padding-bottom: 40px;
            text-align: center;
        }

        .page-header h2 {
            font-weight: 800;
            color: white;
            letter-spacing: -0.5px;
            margin-top: 15px;
        }

        /* CARD STYLE */
        .history-card {
            background: var(--surface);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 18px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #334155;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .history-card:hover {
            transform: translateY(-5px);
            background: #ffffff;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .nis-badge {
            background: #f1f5f9;
            color: var(--brand-navy);
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            border: 1px solid #e2e8f0;
        }

        .category-tag {
            font-weight: 800;
            color: var(--brand-blue);
            font-size: 1.1rem;
            display: block;
            margin-top: 8px;
        }

        .report-content {
            background: #f8fafc;
            border-left: 4px solid var(--brand-cyan);
            padding: 12px 15px;
            border-radius: 8px;
            margin: 15px 0;
            color: #475569;
            font-size: 0.95rem;
        }

        /* STATUS PILLS */
        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .st-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .st-proses {
            background: #e0f2fe;
            color: #075985;
        }

        .st-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .history-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .history-modal.show {
            display: flex;
        }

        .history-panel {
            background: white;
            width: 100%;
            max-width: 850px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 24px;
            color: #1e293b;
        }

        .history-header {
            padding: 20px 25px;
            background: var(--brand-navy);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .photo-frame {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 15px;
            border: 3px solid #f1f5f9;
        }

        .history-box {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
        }

        .label-small {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: #64748b;
            display: block;
            margin-bottom: 4px;
        }
    </style>
</head>

<body>

    <div class="container pb-5">
        <div class="top-nav animate__animated animate__fadeInLeft">
            <a href="index.php" class="btn-back-top">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="page-header animate__animated animate__fadeInDown">
            <div class="mb-2">
                <i class="fas fa-clock-rotate-left text-warning fa-3x"></i>
            </div>
            <h2>Arsip Histori Aspirasi</h2>
            <p class="text-white-50">Menampilkan seluruh jejak laporan yang telah Anda kirimkan</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php
                if ($data && mysqli_num_rows($data) > 0) {
                    $delay = 0;
                    while ($d = mysqli_fetch_array($data)) {
                        $delay += 0.05;
                        $foto = !empty($d['foto']) ? '../assets/img/aspirasi/' . $d['foto'] : 'https://via.placeholder.com/600x400?text=No+Image';
                ?>
                        <div class="history-card animate__animated animate__fadeInUp"
                            style="animation-delay: <?= $delay; ?>s"
                            onclick="openHistoryDetail(this)"
                            data-id="<?= $d['id_pelaporan']; ?>"
                            data-nis="<?= htmlspecialchars($d['nis']); ?>"
                            data-kategori="<?= htmlspecialchars($d['ket_kategori']); ?>"
                            data-lokasi="<?= htmlspecialchars($d['lokasi']); ?>"
                            data-ket="<?= htmlspecialchars($d['ket']); ?>"
                            data-foto="<?= htmlspecialchars($foto); ?>"
                            data-tanggal="<?= date('d M Y, H:i', strtotime($d['tgl_input'])); ?> WIB"
                            data-status="<?= htmlspecialchars($d['status']); ?>"
                            data-feedback="<?= htmlspecialchars($d['feedback']); ?>">

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="nis-badge">ID: #ASP-<?= $d['id_pelaporan']; ?></span>
                                    <span class="text-muted small ml-2"><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($d['tgl_input'])); ?></span>
                                </div>
                                <?php
                                $statusClass = ($d['status'] == 'Selesai') ? 'st-selesai' : (($d['status'] == 'Proses') ? 'st-proses' : 'st-menunggu');
                                $statusIcon = ($d['status'] == 'Selesai') ? 'fa-check-circle' : (($d['status'] == 'Proses') ? 'fa-spinner fa-spin' : 'fa-clock');
                                ?>
                                <div class="status-pill <?= $statusClass; ?>">
                                    <i class="fas <?= $statusIcon; ?>"></i> <?= $d['status']; ?>
                                </div>
                            </div>

                            <span class="category-tag"><?= $d['ket_kategori']; ?></span>
                            <div class="small text-muted mb-2"><i class="fas fa-map-marker-alt text-danger"></i> <?= $d['lokasi']; ?></div>

                            <div class="report-content text-truncate">
                                "<?= $d['ket']; ?>"
                            </div>

                            <div class="text-right">
                                <span class="text-primary font-weight-bold small">Klik Detail <i class="fas fa-eye ml-1"></i></span>
                            </div>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="history-card text-center py-5" style="cursor: default;">
                        <i class="fas fa-folder-open fa-3x mb-3 text-light"></i>
                        <h5 class="font-weight-bold">Histori Masih Kosong</h5>
                        <p class="text-muted">Anda belum pernah mengirimkan aspirasi.</p>
                        <a href="index.php" class="btn btn-warning font-weight-bold rounded-pill px-4">Kirim Aspirasi Sekarang</a>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>

    <div class="history-modal" id="historyModal">
        <div class="history-panel animate__animated animate__zoomIn animate__faster">
            <div class="history-header">
                <h5 class="m-0 font-weight-bold"><i class="fas fa-file-alt mr-2"></i>Rincian Aspirasi</h5>
                <button class="btn btn-sm btn-light rounded-circle" onclick="closeHistoryDetail()" style="cursor: pointer; z-index: 10001; position: relative;">&times;</button>
            </div>
            <div class="history-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="history-box">
                            <span class="label-small">Isi Laporan</span>
                            <div id="historyKet" class="font-weight-bold" style="white-space: pre-wrap;"></div>
                        </div>
                        <div class="history-box" style="border-left: 4px solid var(--brand-gold);">
                            <span class="label-small">Tanggapan Tim Sarana</span>
                            <div id="historyFeedback" class="font-italic text-muted"></div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="history-box">
                            <span class="label-small">Status Saat Ini</span>
                            <div id="historyStatus"></div>
                        </div>
                        <span class="label-small ml-1">Lampiran Foto</span>
                        <img id="historyFoto" src="" class="photo-frame shadow-sm">
                        <div class="mt-3 small text-muted">
                            <div id="historyTanggal"></div>
                            <div id="historyLokasi"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function getHistoryStatusBadge(status) {
            let cls = (status === 'Selesai') ? 'st-selesai' : (status === 'Proses' ? 'st-proses' : 'st-menunggu');
            let icon = (status === 'Selesai') ? 'fa-check-circle' : (status === 'Proses' ? 'fa-spinner fa-spin' : 'fa-clock');
            return `<div class="status-pill ${cls}"><i class="fas ${icon}"></i> ${status}</div>`;
        }

        function openHistoryDetail(el) {
            document.getElementById('historyKet').innerText = el.dataset.ket;
            document.getElementById('historyFeedback').innerText = el.dataset.feedback;
            document.getElementById('historyStatus').innerHTML = getHistoryStatusBadge(el.dataset.status);
            document.getElementById('historyFoto').src = el.dataset.foto;
            document.getElementById('historyTanggal').innerHTML = `<i class="far fa-calendar-alt"></i> ${el.dataset.tanggal}`;
            document.getElementById('historyLokasi').innerHTML = `<i class="fas fa-map-marker-alt"></i> ${el.dataset.lokasi}`;
            document.getElementById('historyModal').classList.add('show');
            document.body.style.overflow = 'hidden';

            // Add click event listener to close button after modal is opened
            setTimeout(function() {
                var closeBtn = document.querySelector('.history-header .btn');
                if (closeBtn) {
                    closeBtn.addEventListener('click', closeHistoryDetail);
                }
            }, 100);
        }

        function closeHistoryDetail() {
            document.getElementById('historyModal').classList.remove('show');
            document.body.style.overflow = '';
        }

        // Click outside modal to close
        window.onclick = function(event) {
            var modal = document.getElementById('historyModal');
            if (event.target == modal) {
                closeHistoryDetail();
            }
        }

        // ESC key to close modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                var modal = document.getElementById('historyModal');
                if (modal.classList.contains('show')) {
                    closeHistoryDetail();
                }
            }
        });
    </script>
</body>

</html>