<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data
    $sql = "DELETE FROM prodi WHERE id_prodi = ?";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Jika berhasil, redirect kembali ke halaman index
        header("Location: index.php");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error
        die("Error saat menghapus data: " . $koneksi->error);
    }
} else {
    // Jika tidak ada ID, redirect kembali
    header("Location: index.php");
    exit();
}
?>