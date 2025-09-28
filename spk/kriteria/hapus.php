<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // PENTING: Hapus dulu data sub_kriteria yang terhubung sebelum menghapus kriteria utama
    // untuk menghindari error foreign key constraint.
    $koneksi->begin_transaction();
    try {
        // Hapus sub kriteria terkait
        $stmt_sub = $koneksi->prepare("DELETE FROM sub_kriteria WHERE id_kriteria = ?");
        $stmt_sub->bind_param("i", $id);
        $stmt_sub->execute();
        $stmt_sub->close();
        
        // Hapus kriteria utama
        $stmt_main = $koneksi->prepare("DELETE FROM kriteria WHERE id_kriteria = ?");
        $stmt_main->bind_param("i", $id);
        $stmt_main->execute();
        $stmt_main->close();

        // Jika semua berhasil, commit transaksi
        $koneksi->commit();
        
        // Redirect kembali ke halaman index
        header("Location: index.php");
        exit();

    } catch (mysqli_sql_exception $exception) {
        $koneksi->rollback();
        die("Error saat menghapus data: " . $exception->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>