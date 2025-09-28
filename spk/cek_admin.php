<?php
include 'cek_login.php';
if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak. Anda bukan admin.");
    // atau redirect ke halaman lain
    // header("Location: /spk/index.php");
    // exit();
}
?>