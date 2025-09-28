<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

$id = $_GET['id'];

// Ambil data prodi yang akan diedit
$stmt_select = $koneksi->prepare("SELECT * FROM prodi WHERE id_prodi = ?");
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$prodi = $result->fetch_assoc();

// Cek jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_prodi   = $_POST['nama_prodi'];
    $akreditasi   = $_POST['akreditasi'];
    $ukt          = $_POST['ukt'];
    $jumlah_dosen = $_POST['jumlah_dosen'];
    $jenjang      = $_POST['jenjang'];
    $daya_tampung = $_POST['daya_tampung'];

    // Query untuk update data
    $sql = "UPDATE prodi SET nama_prodi=?, akreditasi=?, ukt=?, jumlah_dosen=?, jenjang=?, daya_tampung=? WHERE id_prodi=?";
    
    $stmt_update = $koneksi->prepare($sql);
    $stmt_update->bind_param("ssiisii", $nama_prodi, $akreditasi, $ukt, $jumlah_dosen, $jenjang, $daya_tampung, $id);

    if ($stmt_update->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt_update->error . "</div>";
    }
}
?>

<h1>Edit Program Studi</h1>

<div class="form-container">
    <form action="edit.php?id=<?= $id ?>" method="post">
        <div class="form-group">
            <label for="nama_prodi">Nama Program Studi:</label>
            <input type="text" id="nama_prodi" name="nama_prodi" value="<?= htmlspecialchars($prodi['nama_prodi']) ?>" required>
        </div>
        <div class="form-group">
            <label for="akreditasi">Akreditasi:</label>
            <input type="text" id="akreditasi" name="akreditasi" value="<?= htmlspecialchars($prodi['akreditasi']) ?>" required>
        </div>
        <div class="form-group">
            <label for="ukt">UKT:</label>
            <input type="number" id="ukt" name="ukt" value="<?= htmlspecialchars($prodi['ukt']) ?>" required>
        </div>
        <div class="form-group">
            <label for="jumlah_dosen">Jumlah Dosen:</label>
            <input type="number" id="jumlah_dosen" name="jumlah_dosen" value="<?= htmlspecialchars($prodi['jumlah_dosen']) ?>" required>
        </div>
        <div class="form-group">
            <label for="jenjang">Jenjang:</label>
            <input type="text" id="jenjang" name="jenjang" value="<?= htmlspecialchars($prodi['jenjang']) ?>" required>
        </div>
        <div class="form-group">
            <label for="daya_tampung">Daya Tampung:</label>
            <input type="number" id="daya_tampung" name="daya_tampung" value="<?= htmlspecialchars($prodi['daya_tampung']) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update Data</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>