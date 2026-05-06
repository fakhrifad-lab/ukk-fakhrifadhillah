<?php
include __DIR__ . '/../../config/koneksi.php';

// Auto-migration tetap dipertahankan
$kolomTanggapanSiswa = mysqli_query($koneksi, "SHOW COLUMNS FROM aspirasi LIKE 'tanggapan_siswa'");
if ($kolomTanggapanSiswa && mysqli_num_rows($kolomTanggapanSiswa) === 0) {
    mysqli_query($koneksi, "ALTER TABLE aspirasi ADD COLUMN tanggapan_siswa TEXT NULL AFTER feedback");
}

function tgl_indo($tanggal)
{
    $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

function status($status)
{
    if ($status == "Menunggu") {
        return "<span class='badge bg-orange-subtle text-orange border border-orange-subtle rounded-pill px-3'>Menunggu</span>";
    } elseif ($status == "Proses") {
        return "<span class='badge bg-indigo-subtle text-indigo border border-indigo-subtle rounded-pill px-3'>Proses</span>";
    } else {
        return "<span class='badge bg-green-subtle text-green border border-green-subtle rounded-pill px-3'>Selesai</span>";
    }
}

// LOGIKA FILTER TETAP SAMA
$where = "WHERE 1=1";
if (!empty($_GET['tanggal'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_GET['tanggal']);
    $where .= " AND DATE(input_aspirasi.tgl_input)='$tanggal'";
}
if (!empty($_GET['bulan'])) {
    $bulan = mysqli_real_escape_string($koneksi, $_GET['bulan']);
    $where .= " AND MONTH(input_aspirasi.tgl_input)='$bulan'";
}
if (!empty($_GET['nis'])) {
    $nis = mysqli_real_escape_string($koneksi, $_GET['nis']);
    $where .= " AND input_aspirasi.nis='$nis'";
}
if (!empty($_GET['status'])) {
    $statusFilter = mysqli_real_escape_string($koneksi, $_GET['status']);
    $where .= " AND aspirasi.status='$statusFilter'";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --indigo-soft: #eef2ff;
            --slate-900: #0f172a;
            --slate-500: #64748b;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--slate-900);
        }

        /* Utility Badge Colors */
        .bg-indigo-subtle {
            background: #eef2ff;
        }

        .text-indigo {
            color: #4f46e5;
        }

        .border-indigo-subtle {
            border-color: #c7d2fe !important;
        }

        .bg-orange-subtle {
            background: #fff7ed;
        }

        .text-orange {
            color: #ea580c;
        }

        .border-orange-subtle {
            border-color: #fed7aa !important;
        }

        .bg-green-subtle {
            background: #f0fdf4;
        }

        .text-green {
            color: #16a34a;
        }

        .border-green-subtle {
            border-color: #bbf7d0 !important;
        }

        .header-section {
            background: #ffffff;
            padding: 30px 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
        }

        .form-select,
        .form-control {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .table thead th {
            background: #f8fafc;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: var(--slate-500);
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 20px;
        }

        .table tbody td {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Chat Styling Selaras */
        .chat-container {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            border: 1px solid #e2e8f0;
        }

        .chat-bubble {
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 10px;
            max-width: 85%;
            font-size: 0.85rem;
        }

        .chat-admin {
            background-color: var(--primary);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 2px;
        }

        .chat-siswa {
            background-color: #ffffff;
            color: var(--slate-900);
            margin-right: auto;
            border-bottom-left-radius: 2px;
            border: 1px solid #e2e8f0;
        }

        .report-preview {
            background: #f8fafc;
            border-left: 4px solid var(--primary);
            padding: 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #334155;
        }

        .modal-info-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 12px;
        }

        .modal-report-image {
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>

    <div class="header-section">
        <div class="container">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-indigo-subtle text-indigo p-3 rounded-4 me-3">
                    <i class="fas fa-file-invoice fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-800 mb-0">Manajemen Pengaduan</h4>
                    <p class="text-muted small mb-0">Verifikasi dan tindak lanjuti laporan sarana sekolah</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="card p-4 mb-4">
            <form action="index.php" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="page" value="pengaduan">
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-bold text-muted">TANGGAL</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
                </div>
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-bold text-muted">BULAN</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua</option>
                        <?php foreach ([1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"] as $n => $m): ?>
                            <option value="<?= $n ?>" <?= ($_GET['bulan'] ?? '') == $n ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">SISWA</label>
                    <select name="nis" class="form-select">
                        <option value="">Cari Siswa...</option>
                        <?php
                        $siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama ASC");
                        while ($s = mysqli_fetch_assoc($siswa)) {
                            $sel = ($_GET['nis'] ?? '') == $s['nis'] ? 'selected' : '';
                            echo "<option value='$s[nis]' $sel>$s[nama] ($s[kelas])</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">STATUS</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="Menunggu" <?= ($_GET['status'] ?? '') == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="Proses" <?= ($_GET['status'] ?? '') == 'Proses' ? 'selected' : '' ?>>Proses</option>
                        <option value="Selesai" <?= ($_GET['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="index.php?page=pengaduan" class="btn btn-light border flex-grow-1" style="border-radius:10px; font-weight:600;">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Pelapor</th>
                            <th>Detail Laporan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, siswa.nama, siswa.kelas, aspirasi.feedback 
                                FROM input_aspirasi
                                JOIN kategori ON input_aspirasi.id_kategori=kategori.id_kategori
                                JOIN aspirasi ON aspirasi.id_pelaporan=input_aspirasi.id_pelaporan
                                JOIN siswa ON siswa.nis=input_aspirasi.nis
                                $where ORDER BY CASE WHEN aspirasi.status='Selesai' THEN 1 ELSE 0 END, id_pelaporan DESC";

                        $data = mysqli_query($koneksi, $sql);
                        while ($d = mysqli_fetch_assoc($data)) {
                            $path_foto = "../assets/img/aspirasi/" . ($d['foto'] ?: 'default.png');
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold" style="color:var(--slate-900)"><?= $d['nama'] ?></div>
                                    <div class="small text-muted"><?= $d['kelas'] ?> • <?= tgl_indo($d['tgl_input']) ?></div>
                                </td>
                                <td>
                                    <div class="text-truncate small" style="max-width: 250px;"><?= $d['ket'] ?></div>
                                    <span class="badge bg-light text-muted border fw-normal" style="font-size:0.7rem">#<?= $d['ket_kategori'] ?></span>
                                </td>
                                <td class="text-center"><?= status($d['status']) ?></td>
                                <td class="text-center pe-4">
                                    <button class="btn btn-white btn-sm border px-3 rounded-pill shadow-sm fw-bold"
                                        style="font-size: 0.8rem;"
                                        data-bs-toggle="modal" data-bs-target="#tanggapiModal"
                                        data-id="<?= $d['id_pelaporan'] ?>" data-nama="<?= $d['nama'] ?>"
                                        data-nis="<?= $d['nis'] ?>" data-kelas="<?= $d['kelas'] ?>"
                                        data-waktu="<?= tgl_indo($d['tgl_input']) ?> <?= date('H:i', strtotime($d['tgl_input'])) ?> WIB"
                                        data-kategori="<?= $d['ket_kategori'] ?>" data-ket="<?= htmlspecialchars($d['ket']) ?>"
                                        data-status="<?= $d['status'] ?>" data-feedback="<?= $d['feedback'] ?>"
                                        data-foto="<?= $path_foto ?>">
                                        <i class="fas fa-search me-1 text-indigo"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tanggapiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
                <form method="POST" action="update_status.php" onsubmit="return validasiForm()" id="updateStatusForm">
                    <div class="modal-header border-0 pt-4 px-4">
                        <h5 class="modal-title fw-800"><i class="fas fa-comment-dots me-2 text-indigo"></i>Detail & Respon Laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body px-4">
                        <input type="hidden" name="id_pelaporan" id="modal_id">

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="modal-info-item">
                                    <span class="text-muted fw-bold" style="font-size: 0.65rem; text-transform: uppercase;">Pelapor</span>
                                    <div class="fw-bold text-dark" id="modal_nama_label"></div>
                                    <div class="small text-muted" id="modal_identitas_label"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modal-info-item">
                                    <span class="text-muted fw-bold" style="font-size: 0.65rem; text-transform: uppercase;">Kategori</span>
                                    <div class="fw-bold"><span id="modal_kategori_label" class="badge bg-indigo-subtle text-indigo"></span></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="modal-info-item">
                                    <span class="text-muted fw-bold" style="font-size: 0.65rem; text-transform: uppercase;">Waktu</span>
                                    <div class="fw-bold small text-dark" id="modal_waktu_label"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-7">
                                <label class="small fw-bold text-muted mb-2">ISI LAPORAN</label>
                                <div id="modal_ket_label" class="report-preview"></div>
                            </div>
                            <div class="col-md-5">
                                <label class="small fw-bold text-muted mb-2">BUKTI FOTO</label>
                                <img id="modal_img_preview" src="" class="modal-report-image w-100" style="max-height: 180px; cursor:zoom-in;" onclick="viewImage(this.src)">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-2 d-flex justify-content-between">
                                DISKUSI INTERAKTIF <span><i class="fas fa-messages text-indigo"></i></span>
                            </label>
                            <div id="modal_chat_box" class="chat-container mb-2" style="height: 160px; overflow-y: auto;"></div>
                            <div class="input-group shadow-sm" style="border-radius:12px; overflow:hidden;">
                                <input type="text" id="chat_admin_input" class="form-control border-0 bg-light" placeholder="Kirim pesan ke siswa...">
                                <button class="btn btn-primary px-3" type="button" onclick="kirimChatAdmin()"><i class="fas fa-paper-plane"></i></button>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="small fw-bold text-muted mb-2">UPDATE STATUS</label>
                                <select name="status" id="modal_status" class="form-select fw-bold border-2 shadow-sm">
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Proses">Proses</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="small fw-bold text-muted mb-2">TANGGAPAN RESMI (FINAL)</label>
                                <textarea name="feedback" id="modal_feedback" class="form-control border-2 shadow-sm" rows="2" placeholder="Tuliskan solusi akhir..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4 pt-2">
                        <button type="button" id="btn_delete" class="btn btn-danger px-4 fw-bold me-2" style="border-radius:10px;">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                        <button type="button" class="btn btn-light px-4 fw-bold" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold" style="border-radius:10px;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function validasiForm() {
            // Check if report is already completed
            if (window.isCompletedReport) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak dapat diubah',
                    text: 'Laporan yang sudah selesai tidak dapat diubah.'
                });
                return false;
            }

            var status = document.getElementById('modal_status').value;
            var feedback = document.getElementById('modal_feedback').value.trim();
            if (status === 'Selesai' && feedback === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Tanggapan resmi wajib diisi jika status Selesai!'
                });
                return false;
            }
            return true;
        }

        function viewImage(url) {
            Swal.fire({
                imageUrl: url,
                imageAlt: 'Bukti Laporan',
                showConfirmButton: false,
                width: 'auto'
            });
        }

        function toggleEditFields(isCompleted) {
            var feedback = document.getElementById('modal_feedback');
            var statusSelect = document.getElementById('modal_status');
            var submitBtn = document.querySelector('#updateStatusForm button[type="submit"]');
            
            if (isCompleted) {
                statusSelect.disabled = true;
                feedback.disabled = true;
                statusSelect.classList.add('bg-light', 'text-muted');
                feedback.classList.add('bg-light', 'text-muted');
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-secondary');
                submitBtn.classList.remove('btn-primary');
            } else {
                statusSelect.disabled = false;
                feedback.disabled = false;
                statusSelect.classList.remove('bg-light', 'text-muted');
                feedback.classList.remove('bg-light', 'text-muted');
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-primary');
            }
        }

        function loadChat() {
            let id = document.getElementById('modal_id').value;
            if (!id) return;
            fetch('/fakhri-ukk/admin/load_chat.php?id_pelaporan=' + id)
                .then(res => res.text())
                .then(data => {
                    let box = document.getElementById('modal_chat_box');
                    box.innerHTML = data;
                    box.scrollTop = box.scrollHeight;
                });
        }

        function kirimChatAdmin() {
            let pesan = document.getElementById('chat_admin_input').value.trim();
            let id = document.getElementById('modal_id').value;
            if (pesan === "") return;
            fetch('/fakhri-ukk/admin/kirim_chat.php', {
                    method: 'POST',
                    body: new URLSearchParams({
                        id_pelaporan: id,
                        pesan: pesan
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('chat_admin_input').value = '';
                        loadChat();
                    }
                });
        }

        var modal = document.getElementById('tanggapiModal');
        var currentId = null;
        
        modal.addEventListener('show.bs.modal', function(event) {
            var btn = event.relatedTarget;
            currentId = btn.getAttribute('data-id');
            var status = btn.getAttribute('data-status');
            var isCompleted = (status === 'Selesai');
            
            // Store completion flag globally for validation
            window.isCompletedReport = isCompleted;
            
            document.getElementById('modal_id').value = currentId;
            document.getElementById('modal_nama_label').innerText = btn.getAttribute('data-nama');
            document.getElementById('modal_identitas_label').innerText = btn.getAttribute('data-nis') + " • " + btn.getAttribute('data-kelas');
            document.getElementById('modal_kategori_label').innerText = btn.getAttribute('data-kategori');
            document.getElementById('modal_waktu_label').innerText = btn.getAttribute('data-waktu');
            document.getElementById('modal_ket_label').innerText = btn.getAttribute('data-ket');
            document.getElementById('modal_status').value = status;
            document.getElementById('modal_feedback').value = btn.getAttribute('data-feedback');
            document.getElementById('modal_img_preview').src = btn.getAttribute('data-foto');
            toggleEditFields(isCompleted);
            loadChat();
        });

        document.getElementById('btn_delete').addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'hapus_pengaduan.php';
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'id_pelaporan';
                input.value = currentId;
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        });

        document.getElementById("chat_admin_input").addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                kirimChatAdmin();
            }
        });
    </script>
</body>

</html>