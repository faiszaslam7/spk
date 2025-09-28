<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'spk-prodi-unimal';

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>