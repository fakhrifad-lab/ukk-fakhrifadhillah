<?php
require_once __DIR__ . "/auth.php";

unset($_SESSION['siswa_login'], $_SESSION['siswa_nis'], $_SESSION['siswa_nama'], $_SESSION['siswa_kelas']);
session_regenerate_id(true);

header('Location: login.php');
exit;
