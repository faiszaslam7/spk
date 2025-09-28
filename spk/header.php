<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Pemilihan Prodi UNIMAL</title>
    <link rel="stylesheet" href="/spk/style.css"> </head>
<body>
    <?php if(isset($_SESSION['id_user'])): ?>
    <div class="navbar">
        <div class="nav-left">
            <a href="/spk/index.php">Proses SPK</a>
            <a href="/spk/hasil.php">Riwayat Hasil</a>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="/spk/prodi/">Kelola Prodi</a>
                <a href="/spk/kriteria/">Kelola Kriteria</a>
                <a href="/spk/subkriteria/">Kelola Sub Kriteria</a>
            <?php endif; ?>
        </div>
        <div class="nav-right">
            <span class="user-info">Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
            <a href="/spk/logout.php">Sign Out</a>
        </div>
    </div>
    <?php endif; ?>
    <div class="container">