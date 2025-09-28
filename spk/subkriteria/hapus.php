<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM sub_kriteria WHERE id_sub = ?";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        die("Error saat menghapus data: " . $koneksi->error);
    }
} else {
    header("Location: index.php");
    exit();
}
?>