<?php
$koneksi = mysqli_connect("localhost", "root", "", "pengaduan_db");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Check aspirasi table structure
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM aspirasi");
echo "<h2>Kolom dalam tabel aspirasi:</h2><ul>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>" . $row['Field'] . " (" . $row['Type'] . ")</li>";
}
echo "</ul>";

// Check siswa table structure
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM siswa");
echo "<h2>Kolom dalam tabel siswa:</h2><ul>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>" . $row['Field'] . " (" . $row['Type'] . ")</li>";
}
echo "</ul>";

// Check kategori table structure
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM kategori");
echo "<h2>Kolom dalam tabel kategori:</h2><ul>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>" . $row['Field'] . " (" . $row['Type'] . ")</li>";
}
echo "</ul>";

// Sample data from aspirasi
$result = mysqli_query($koneksi, "SELECT * FROM aspirasi LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    echo "<h2>Sample data dari aspirasi:</h2><pre>";
    print_r($row);
    echo "</pre>";
} else {
    echo "<p>Tidak ada data dalam tabel aspirasi</p>";
}

// Sample data from siswa
$result = mysqli_query($koneksi, "SELECT * FROM siswa LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    echo "<h2>Sample data dari siswa:</h2><pre>";
    print_r($row);
    echo "</pre>";
} else {
    echo "<p>Tidak ada data dalam tabel siswa</p>";
}

mysqli_close($koneksi);
?>