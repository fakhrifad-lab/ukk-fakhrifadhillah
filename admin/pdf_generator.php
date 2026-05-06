<?php
// PDF Generator untuk Laporan Aspirasi
require_once('../config/koneksi.php');

class PDFGenerator {
    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function generatePDF() {
        // Query data laporan
        $query = "SELECT a.*, s.nama, s.nis, k.ket_kategori, ia.tgl_input
                  FROM input_aspirasi ia
                  JOIN aspirasi a ON a.id_pelaporan = ia.id_pelaporan
                  JOIN kategori k ON k.id_kategori = ia.id_kategori
                  LEFT JOIN siswa s ON s.nis = ia.nis
                  ORDER BY ia.tgl_input DESC";
        $result = mysqli_query($this->koneksi, $query);

        if (!$result) {
            die("Error: " . mysqli_error($this->koneksi));
        }

        // Generate HTML untuk PDF
        $html = $this->generateHTML($result);

        // Try to generate actual PDF using wkhtmltopdf if available
        if ($this->isWkhtmltopdfAvailable()) {
            $this->generateRealPDF($html);
        } else {
            // Fallback: download as HTML with PDF-like styling
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="laporan_aspirasi_' . date('Y-m-d') . '.html"');
            echo $html;
        }
    }

    private function generateHTML($result) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Aspirasi Siswa</title>
            <style>
                @page { margin: 20mm; }
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 20px;
                    font-size: 12px;
                    line-height: 1.4;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #4f46e5;
                    padding-bottom: 20px;
                }
                .header h1 {
                    margin: 0;
                    color: #4f46e5;
                    font-size: 24px;
                    font-weight: bold;
                }
                .header p {
                    margin: 5px 0;
                    color: #666;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                    font-size: 11px;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                    vertical-align: top;
                }
                th {
                    background-color: #4f46e5;
                    color: white;
                    font-weight: bold;
                    text-align: center;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                .status-menunggu {
                    background-color: #fff7ed;
                    color: #ea580c;
                    padding: 2px 6px;
                    border-radius: 4px;
                    font-size: 10px;
                    font-weight: bold;
                }
                .status-proses {
                    background-color: #f0f9ff;
                    color: #0284c7;
                    padding: 2px 6px;
                    border-radius: 4px;
                    font-size: 10px;
                    font-weight: bold;
                }
                .status-selesai {
                    background-color: #f0fdf4;
                    color: #16a34a;
                    padding: 2px 6px;
                    border-radius: 4px;
                    font-size: 10px;
                    font-weight: bold;
                }
                .footer {
                    margin-top: 30px;
                    text-align: center;
                    color: #666;
                    font-size: 10px;
                    border-top: 1px solid #ddd;
                    padding-top: 10px;
                }
                .no-data {
                    text-align: center;
                    padding: 40px;
                    color: #666;
                    font-style: italic;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Laporan Aspirasi Siswa</h1>
                <p>Sistem Pelaporan Sarana Prasarana Sekolah</p>
                <p>Tanggal: ' . date('d F Y') . '</p>
            </div>';

        if (mysqli_num_rows($result) > 0) {
            $html .= '<table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="25%">Nama Siswa</th>
                        <th width="15%">NIS</th>
                        <th width="25%">Kategori</th>
                        <th width="15%">Status</th>
                    </tr>
                </thead>
                <tbody>';

            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $html .= '<tr>';
                $html .= '<td style="text-align: center;">' . $no++ . '</td>';
                $html .= '<td>' . date('d/m/Y H:i', strtotime($row['tgl_input'])) . '</td>';
                $html .= '<td>' . htmlspecialchars($row['nama'] ?? '-') . '</td>';
                $html .= '<td>' . htmlspecialchars($row['nis'] ?? '-') . '</td>';
                $html .= '<td>' . htmlspecialchars($row['ket_kategori'] ?? '-') . '</td>';

                $statusClass = 'status-' . strtolower($row['status']);
                $html .= '<td style="text-align: center;"><span class="' . $statusClass . '">' . htmlspecialchars($row['status']) . '</span></td>';
                $html .= '</tr>';
            }

            $html .= '</tbody></table>';
        } else {
            $html .= '<div class="no-data">Belum ada laporan aspirasi yang tersedia.</div>';
        }

        $html .= '<div class="footer">';
        $html .= '<p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '<p>Total Laporan: ' . mysqli_num_rows($result) . ' laporan</p>';
        $html .= '</div>';

        $html .= '</body></html>';

        return $html;
    }

    private function isWkhtmltopdfAvailable() {
        // Check if wkhtmltopdf is available
        $output = shell_exec('where wkhtmltopdf 2>nul');
        return !empty(trim($output));
    }

    private function generateRealPDF($html) {
        $tempHtmlFile = tempnam(sys_get_temp_dir(), 'html_') . '.html';
        $tempPdfFile = tempnam(sys_get_temp_dir(), 'pdf_') . '.pdf';

        // Write HTML to temp file
        file_put_contents($tempHtmlFile, $html);

        // Convert HTML to PDF using wkhtmltopdf
        $command = "wkhtmltopdf --page-size A4 --orientation Portrait --margin-top 20mm --margin-bottom 20mm --margin-left 20mm --margin-right 20mm \"$tempHtmlFile\" \"$tempPdfFile\" 2>&1";

        exec($command, $output, $returnVar);

        // Clean up temp HTML file
        unlink($tempHtmlFile);

        if ($returnVar === 0 && file_exists($tempPdfFile)) {
            // Set headers for PDF download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="laporan_aspirasi_' . date('Y-m-d') . '.pdf"');
            header('Content-Length: ' . filesize($tempPdfFile));
            header('Cache-Control: private, max-age=0, must-revalidate');
            header('Pragma: public');

            // Output PDF content
            readfile($tempPdfFile);

            // Clean up temp PDF file
            unlink($tempPdfFile);
        } else {
            // Fallback to HTML if PDF generation fails
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="laporan_aspirasi_' . date('Y-m-d') . '.html"');
            echo $html;
        }
    }
}

// Usage
if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
    $pdfGen = new PDFGenerator($koneksi);
    $pdfGen->generatePDF();
    exit;
}

// Jika tidak ada request download, redirect ke halaman laporan
header('Location: index.php?page=laporan');
exit;
?>