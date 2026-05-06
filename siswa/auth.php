<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function siswaSudahLogin()
{
    return isset($_SESSION['siswa_login']) && $_SESSION['siswa_login'] === true && !empty($_SESSION['siswa_nis']);
}

function siswaNisLogin()
{
    return $_SESSION['siswa_nis'] ?? '';
}

function siswaNamaLogin()
{
    return $_SESSION['siswa_nama'] ?? '';
}

function siswaKelasLogin()
{
    return $_SESSION['siswa_kelas'] ?? '';
}

function wajibLoginSiswa($tujuan = 'login.php')
{
    if (!siswaSudahLogin()) {
        header('Location: ' . $tujuan);
        exit;
    }
}
