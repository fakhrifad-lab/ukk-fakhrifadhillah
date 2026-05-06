<?php
require_once('../config/koneksi.php');
// Query untuk mengambil laporan pengaduan dengan detail siswa dan kategori
// Mengikuti pola yang sama seperti di data_pengaduan.php (yang bekerja)
$query = "SELECT a.*, s.nama, s.nis, k.ket_kategori, ia.tgl_input 
          FROM input_aspirasi ia
          JOIN aspirasi a ON a.id_pelaporan = ia.id_pelaporan
          JOIN kategori k ON k.id_kategori = ia.id_kategori
          LEFT JOIN siswa s ON s.nis = ia.nis
          ORDER BY ia.tgl_input DESC";
$result = mysqli_query($koneksi, $query);

// Debug query error
if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Aspirasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        :root {
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --sidebar-bg: #0f172a;
            --bg-body: #f8fafc;
            --text-dark: #0f172a;
            --text-light: #64748b;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
        }
        .container-fluid {
            padding: 2rem !important;
        }
        .card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02) !important;
            margin-bottom: 2rem;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1.25rem !important;
        }
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        .table th, .table td {
            padding: 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }
        .table thead th {
            background-color: var(--accent);
            color: white;
            border-bottom: 2px solid var(--accent-hover);
        }
        .table tbody tr:hover {
            background-color: var(--primary-light);
        }
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .status-Menunggu { background-color: #fff7ed; color: #ea580c; }
        .status-Proses { background-color: #f0f9ff; color: #0284c7; }
        .status-Selesai { background-color: #f0fdf4; color: #16a34a; }
        .btn-print {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.2s;
        }
        .btn-print:hover {
            background-color: var(--accent-hover);
        }
        .btn-print i {
            font-size: 1rem;
        }
        .no-data {
            text-align: center;
            padding: 2rem;
            color: var(--text-light);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Laporan Aspirasi Siswa</h4>
            <div class="d-flex justify-content-between align-items-center">
                <span>Total Laporan: <?= mysqli_num_rows($result); ?> Laporan</span>
                <button class="btn-print" onclick="showPreview()">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Nama Siswa</th>
<th>NIS</th>
<th>Kategori</th>
<th>Status</th>
</tr>
</thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                             <tr>
                                 <td><?= $no++; ?></td>
                                 <td><?= date('d/m/Y H:i', strtotime($row['tgl_input'])); ?></td>
                                 <td><?= htmlspecialchars($row['nama'] ?? '-'); ?></td>
                                 <td><?= htmlspecialchars($row['nis'] ?? '-'); ?></td>
                                 <td><?= htmlspecialchars($row['ket_kategori'] ?? '-'); ?></td>
                                 <td>
                                     <span class="badge bg-primary status-badge status-<?= strtolower($row['status']); ?>">
                                         <?= htmlspecialchars($row['status']); ?>
                                     </span>
                                 </td>
                             </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="no-data">
                <i class="fas fa-file-alt fa-3x mb-3"></i>
                <p>Belum ada laporan aspirasi yang tersedia.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Preview Laporan Aspirasi</h5>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="pdf-preview-container" style="background: white; padding: 20px; border: 1px solid #ddd; margin: 0 auto; max-width: 800px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <!-- PDF Preview Content -->
                        <div class="pdf-header" style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 20px;">
                            <h1 style="margin: 0; color: #4f46e5; font-size: 24px; font-weight: bold;">Laporan Aspirasi Siswa</h1>
                            <p style="margin: 5px 0; color: #666; font-size: 14px;">Sistem Pelaporan Sarana Prasarana Sekolah</p>
                            <p style="margin: 5px 0; color: #666; font-size: 14px;">Tanggal: <?php echo date('d F Y'); ?></p>
                        </div>

                        <?php if(mysqli_num_rows($result) > 0): ?>
                        <div class="pdf-table">
                            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; font-family: Arial, sans-serif;">
                                <thead>
                                    <tr>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">No</th>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">Tanggal</th>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">Nama Siswa</th>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">NIS</th>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">Kategori</th>
                                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #4f46e5; color: white; font-weight: bold;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    mysqli_data_seek($result, 0); // Reset pointer
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result)):
                                    ?>
                                    <tr style="background-color: <?php echo ($no % 2 == 0) ? '#f9f9f9' : '#ffffff'; ?>;">
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><?php echo $no++; ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px;"><?php echo date('d/m/Y H:i', strtotime($row['tgl_input'])); ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($row['nama'] ?? '-'); ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($row['nis'] ?? '-'); ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($row['ket_kategori'] ?? '-'); ?></td>
                                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                            <?php
                                            $statusClass = strtolower($row['status']);
                                            $bgColor = '#fff7ed';
                                            $textColor = '#ea580c';
                                            if ($statusClass === 'proses') {
                                                $bgColor = '#f0f9ff';
                                                $textColor = '#0284c7';
                                            } elseif ($statusClass === 'selesai') {
                                                $bgColor = '#f0fdf4';
                                                $textColor = '#16a34a';
                                            }
                                            ?>
                                            <span style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold;">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #666; font-style: italic;">
                            <i class="fas fa-file-alt fa-3x mb-3" style="color: #ddd;"></i>
                            <p>Belum ada laporan aspirasi yang tersedia.</p>
                        </div>
                        <?php endif; ?>

                        <div class="pdf-footer" style="margin-top: 30px; text-align: center; color: #666; font-size: 10px; border-top: 1px solid #ddd; padding-top: 10px;">
                            <p>Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?></p>
                            <p>Total Laporan: <?php echo mysqli_num_rows($result); ?> laporan</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closePreviewModal()">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="downloadPDF()">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../../assets/js/sb-admin-2.min.js"></script>

    <!-- Include jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>



    <script>
        function showPreview() {
            // Show modal using pure JavaScript
            const modal = document.getElementById('previewModal');
            modal.style.display = 'block';
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');

            // Add modal-open class to body
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';

            // Create backdrop
            let backdrop = document.querySelector('.modal-backdrop');
            if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }

            // Ensure close button works
            const closeBtn = modal.querySelector('.btn-secondary');
            if (closeBtn) {
                closeBtn.onclick = closePreviewModal;
            }
        }

        function closePreviewModal() {
            // Close modal using pure JavaScript
            const modal = document.getElementById('previewModal');
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');

            // Remove modal-open class from body
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';

            // Remove backdrop
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        }

        // Modal event handlers - disabled as per user request
        // Only close button at bottom should work

        async function downloadPDF() {
            // Close preview modal first
            closePreviewModal();

            // Show loading indicator
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
            btn.disabled = true;

            try {
                console.log('Starting PDF generation...');

                // Check if jsPDF is available
                if (!window.jspdf) {
                    throw new Error('jsPDF library not loaded');
                }

                const { jsPDF } = window.jspdf;
                console.log('jsPDF loaded successfully');

                // Create PDF document
                const pdf = new jsPDF('p', 'mm', 'a4');
                console.log('PDF document created');

                // Get the table content from the main page (not modal)
                const tableElement = document.querySelector('.table-responsive');
                if (!tableElement) {
                    throw new Error('Table element not found');
                }

                console.log('Converting table to canvas...');

                // Convert table to canvas
                const canvas = await html2canvas(tableElement, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    width: 800,
                    height: 600
                });

                console.log('Canvas created, size:', canvas.width, 'x', canvas.height);

                const imgData = canvas.toDataURL('image/png');
                const imgWidth = 190; // A4 width in mm minus margins
                const pageHeight = 297; // A4 height in mm
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                console.log('Image dimensions:', imgWidth, 'x', imgHeight);

                // Add header
                pdf.setFontSize(20);
                pdf.setTextColor(79, 70, 229); // Indigo color
                pdf.text('Laporan Aspirasi Siswa', 105, 20, { align: 'center' });

                pdf.setFontSize(12);
                pdf.setTextColor(102, 102, 102);
                pdf.text('Sistem Pelaporan Sarana Prasarana Sekolah', 105, 30, { align: 'center' });
                pdf.text('Tanggal: <?php echo date('d F Y'); ?>', 105, 40, { align: 'center' });

                // Add image to PDF
                pdf.addImage(imgData, 'PNG', 10, 50, imgWidth, imgHeight);

                // Add footer
                pdf.setFontSize(8);
                pdf.setTextColor(102, 102, 102);
                pdf.text('Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?>', 10, pageHeight - 10);
                pdf.text('Total Laporan: <?php echo mysqli_num_rows($result); ?> laporan', 10, pageHeight - 5);

                console.log('PDF generated successfully, saving...');

                // Save PDF
                pdf.save('laporan_aspirasi_<?php echo date('Y-m-d'); ?>.pdf');

                console.log('PDF saved successfully');

            } catch (error) {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF: ' + error.message + '. Please try again.');
            } finally {
                // Reset button
                btn.innerHTML = '<i class="fas fa-download"></i> Download PDF';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>