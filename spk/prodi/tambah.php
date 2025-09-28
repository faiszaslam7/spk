<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_prodi   = $_POST['nama_prodi'];
    $akreditasi   = $_POST['akreditasi'];
    $ukt          = $_POST['ukt'];
    $jumlah_dosen = $_POST['jumlah_dosen'];
    $jenjang      = $_POST['jenjang'];
    $daya_tampung = $_POST['daya_tampung'];

    // Query untuk memasukkan data
    $sql = "INSERT INTO prodi (nama_prodi, akreditasi, ukt, jumlah_dosen, jenjang, daya_tampung) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssiisi", $nama_prodi, $akreditasi, $ukt, $jumlah_dosen, $jenjang, $daya_tampung);

    if ($stmt->execute()) {
        // Redirect ke halaman index prodi setelah berhasil
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt->error . "</div>";
    }
}
?>

<h1>Tambah Program Studi Baru</h1>

<div class="form-container">
    <form action="tambah.php" method="post">
        <div class="form-group">
            <label for="nama_prodi">Nama Program Studi:</label>
            <input type="text" id="nama_prodi" name="nama_prodi" required>
        </div>
        <div class="form-group">
            <label for="akreditasi">Akreditasi:</label>
            <input type="text" id="akreditasi" name="akreditasi" required>
        </div>
        <div class="form-group">
            <label for="ukt">UKT (contoh: 1700000):</label>
            <input type="number" id="ukt" name="ukt" required>
        </div>
        <div class="form-group">
            <label for="jumlah_dosen">Jumlah Dosen:</label>
            <input type="number" id="jumlah_dosen" name="jumlah_dosen" required>
        </div>
        <div class="form-group">
            <label for="jenjang">Jenjang (S1/D3):</label>
            <input type="text" id="jenjang" name="jenjang" required>
        </div>
        <div class="form-group">
            <label for="daya_tampung">Daya Tampung:</label>
            <input type="number" id="daya_tampung" name="daya_tampung" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan Data</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>