<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

wajibLoginSiswa();

$nisLogin = mysqli_real_escape_string($koneksi, siswaNisLogin());

// Sinkronisasi Database
$kolomTanggapanSiswa = mysqli_query($koneksi, "SHOW COLUMNS FROM aspirasi LIKE 'tanggapan_siswa'");
if ($kolomTanggapanSiswa && mysqli_num_rows($kolomTanggapanSiswa) === 0) {
    mysqli_query($koneksi, "ALTER TABLE aspirasi ADD COLUMN tanggapan_siswa TEXT NULL AFTER feedback");
}

$data = mysqli_query($koneksi, "
    SELECT 
        input_aspirasi.id_pelaporan,
        input_aspirasi.nis, 
        input_aspirasi.ket,
        input_aspirasi.foto,
        input_aspirasi.lokasi, 
        kategori.ket_kategori, 
        input_aspirasi.tgl_input, 
        COALESCE(aspirasi.status,'Menunggu') AS status, 
        COALESCE(aspirasi.feedback,'Belum ada tanggapan resmi dari tim sarana.') AS feedback
    FROM input_aspirasi
    JOIN kategori ON kategori.id_kategori=input_aspirasi.id_kategori
    LEFT JOIN aspirasi ON input_aspirasi.id_pelaporan=aspirasi.id_pelaporan
    WHERE input_aspirasi.nis='$nisLogin'
    ORDER BY input_aspirasi.id_pelaporan DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Aspirasi | E-Aspirasi</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-navy: #123458;
            --brand-blue: #1f6f8b;
            --brand-cyan: #4fb0c6;
            --brand-gold: #f2b84b;
            --surface: rgba(255, 255, 255, 0.95);
            --glass: rgba(255, 255, 255, 0.1);
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-attachment: fixed;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: white;
            min-height: 100vh;
        }

        .header-section {
            padding: 40px 0 60px;
        }

        .btn-back-home {
            background: var(--glass);
            backdrop-filter: blur(10px);
            color: white !important;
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
            margin-bottom: 30px;
        }

        .btn-back-home:hover {
            background: var(--brand-gold);
            color: var(--brand-navy) !important;
            transform: translateX(-5px);
        }

        .aspiration-card {
            background: var(--surface);
            border: none;
            border-radius: 24px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border-left: 6px solid transparent;
            color: var(--brand-navy);
        }

        .card-waiting {
            border-left-color: var(--brand-gold);
        }

        .card-process {
            border-left-color: var(--brand-cyan);
        }

        .card-done {
            border-left-color: #2ecc71;
        }

        .status-pill {
            font-size: 11px;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .pill-menunggu {
            background: #fff8e1;
            color: #f39c12;
        }

        .pill-proses {
            background: #e1f5fe;
            color: #039be5;
        }

        .pill-selesai {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .btn-view {
            background: var(--brand-navy);
            color: white;
            border-radius: 14px;
            font-weight: 700;
            padding: 10px 20px;
            border: none;
            transition: 0.3s;
        }

        /* --- MODERN CHAT UI STYLE --- */
        .modal-content {
            border-radius: 28px;
            border: none;
            color: var(--brand-navy);
            overflow: hidden;
        }

        .modal-header {
            background: var(--brand-navy);
            color: white;
            border: none;
            padding: 20px 25px;
        }

        .chat-container {
            background: #f0f2f5;
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
            /* Subtle pattern */
            border-radius: 20px;
            height: 400px;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* CSS untuk load_chat.php (Pastikan output load_chat.php memiliki class ini) */
        .chat-bubble {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 0.9rem;
            line-height: 1.4;
            position: relative;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .chat-siswa {
            align-self: flex-end;
            background: var(--brand-navy);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .chat-admin {
            align-self: flex-start;
            background: white;
            color: #333;
            border-bottom-left-radius: 4px;
            border: 1px solid #e0e0e0;
        }

        .chat-time {
            font-size: 0.7rem;
            display: block;
            margin-top: 5px;
            opacity: 0.7;
        }

        .chat-input-group {
            background: white;
            border-radius: 30px;
            padding: 5px 5px 5px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 2px solid #eef0f2;
            margin-top: 15px;
            transition: 0.3s;
        }

        .chat-input-group:focus-within {
            border-color: var(--brand-cyan);
            box-shadow: 0 0 10px rgba(79, 176, 198, 0.1);
        }

        .chat-input-group input {
            border: none !important;
            flex: 1;
            padding: 10px 0;
            font-size: 0.95rem;
            outline: none;
        }

        .btn-send {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--brand-cyan);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .btn-send:hover {
            background: var(--brand-navy);
            transform: rotate(15deg);
        }
    </style>
</head>

<body>

    <div class="container header-section">
        <div class="d-flex justify-content-start">
            <a href="index.php" class="btn-back-home">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="text-center mb-5">
            <h1 class="font-weight-bold">Status Laporan</h1>
            <p class="text-white-50">Pantau perkembangan aspirasi dan fasilitas sekolah Anda secara real-time</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php while ($d = mysqli_fetch_array($data)):
                        $statusClass = strtolower($d['status']);
                        $cardType = ($d['status'] == 'Menunggu' ? 'waiting' : ($d['status'] == 'Proses' ? 'process' : 'done'));
                        $foto = !empty($d['foto']) ? '../assets/img/aspirasi/' . $d['foto'] : 'https://via.placeholder.com/600x400?text=No+Photo';
                    ?>
                        <div class="aspiration-card card-<?= $cardType; ?>">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center d-none d-md-block">
                                    <div class="text-muted small font-weight-bold">ID</div>
                                    <div class="h5 font-weight-bold mb-0">#<?= $d['id_pelaporan']; ?></div>
                                </div>
                                <div class="col-md-7">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="status-pill pill-<?= $statusClass; ?> mr-3"><?= $d['status']; ?></span>
                                        <span class="text-muted small"><i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($d['tgl_input'])); ?></span>
                                    </div>
                                    <h5 class="font-weight-bold mb-1"><?= $d['ket_kategori']; ?></h5>
                                    <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt mr-1 text-danger"></i> <?= $d['lokasi']; ?></p>
                                </div>
                                <div class="col-md-3 text-right mt-3 mt-md-0">
                                    <button class="btn-view w-100"
                                        onclick="openDetail(this)"
                                        data-id="<?= $d['id_pelaporan']; ?>"
                                        data-kategori="<?= htmlspecialchars($d['ket_kategori']); ?>"
                                        data-lokasi="<?= htmlspecialchars($d['lokasi']); ?>"
                                        data-tanggal="<?= date('d M Y, H:i', strtotime($d['tgl_input'])); ?>"
                                        data-status="<?= $d['status']; ?>"
                                        data-feedback="<?= htmlspecialchars($d['feedback']); ?>"
                                        data-ket="<?= htmlspecialchars($d['ket']); ?>"
                                        data-foto="<?= $foto; ?>">
                                        Buka Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="aspiration-card text-center py-5" style="background: var(--glass); border: 1px solid rgba(255,255,255,0.1);">
                        <i class="fas fa-clipboard-list fa-3x mb-3 text-white-50"></i>
                        <h4 class="font-weight-bold text-white">Belum Ada Laporan</h4>
                        <p class="text-white-50">Anda belum mengirimkan aspirasi apapun.</p>
                        <a href="index.php" class="btn btn-warning font-weight-bold rounded-pill px-4 mt-2">Buat Laporan</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title font-weight-bold" id="detailKategori">Detail Laporan</h5>
                        <small id="detailTanggal" class="opacity-75"></small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="cursor: pointer; z-index: 10001; position: relative;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4" style="background: #f8f9fc;">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="card border-0 shadow-sm rounded-lg mb-4">
                                <div class="card-body">
                                    <label class="small font-weight-bold text-uppercase text-muted mb-2 d-block">Deskripsi Laporan</label>
                                    <p id="detailKet" class="text-dark mb-0" style="line-height: 1.6;"></p>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm rounded-lg mb-4 bg-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted mb-0">Status & Lokasi</label>
                                        <div id="detailStatus"></div>
                                    </div>
                                    <p class="small text-dark mb-0"><i class="fas fa-map-marker-alt text-danger mr-2"></i> <span id="detailLokasiText"></span></p>
                                </div>
                            </div>

                            <div class="text-center rounded-lg overflow-hidden shadow-sm bg-white p-2">
                                <label class="small font-weight-bold text-uppercase text-muted mb-2 d-block">Lampiran Foto</label>
                                <img id="detailFoto" src="" class="img-fluid rounded" style="max-height: 250px; width: 100%; object-fit: cover;">
                            </div>
                        </div>

                        <div class="col-lg-7 mt-4 mt-lg-0">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="font-weight-bold mb-0 text-primary">
                                    <i class="fas fa-comments-alt mr-2"></i>Diskusi dengan Admin
                                </h6>
                                <span class="badge badge-light px-3 py-2 text-muted">Aktif</span>
                            </div>

                            <div id="chatHistoryContainer" class="chat-container">
                            </div>

                            <form onsubmit="kirimChatSiswa(event)">
                                <input type="hidden" id="chatIdPelaporan">
                                <div class="chat-input-group shadow-sm">
                                    <input type="text" id="chatPesan" placeholder="Tulis balasan Anda..." required autocomplete="off">
                                    <button class="btn-send" type="submit">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openDetail(el) {
            const id = el.dataset.id;
            document.getElementById('chatIdPelaporan').value = id;
            document.getElementById('detailKategori').innerText = el.dataset.kategori;
            document.getElementById('detailTanggal').innerText = el.dataset.tanggal;
            document.getElementById('detailKet').innerText = el.dataset.ket;
            document.getElementById('detailFoto').src = el.dataset.foto;
            document.getElementById('detailLokasiText').innerText = el.dataset.lokasi;

            let status = el.dataset.status;
            let badgeClass = status === 'Menunggu' ? 'pill-menunggu' : (status === 'Proses' ? 'pill-proses' : 'pill-selesai');
            document.getElementById('detailStatus').innerHTML = `<span class="status-pill ${badgeClass}">${status}</span>`;

            loadChatData(id);
            $('#detailModal').modal('show');
        }

        function loadChatData(id) {
            $.ajax({
                url: '../admin/load_chat.php', // Pastikan file ini mengembalikan HTML dengan class .chat-bubble
                type: 'GET',
                data: {
                    id_pelaporan: id
                },
                success: function(res) {
                    $('#chatHistoryContainer').html(res);
                    var container = document.getElementById('chatHistoryContainer');
                    container.scrollTop = container.scrollHeight;
                }
            });
        }

        function kirimChatSiswa(e) {
            e.preventDefault();
            const id = $('#chatIdPelaporan').val();
            const pesan = $('#chatPesan').val();
            if (!pesan.trim()) return;

            $.ajax({
                url: '../admin/kirim_chat.php',
                type: 'POST',
                data: {
                    id_pelaporan: id,
                    pesan: pesan,
                    pengirim: 'siswa'
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#chatPesan').val('');
                        loadChatData(id);
                    }
                }
            });
        }
    </script>
</body>

</html>