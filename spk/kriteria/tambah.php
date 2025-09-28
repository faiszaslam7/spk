<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode          = $_POST['kode'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $sifat         = $_POST['sifat'];

    $sql = "INSERT INTO kriteria (kode, nama_kriteria, sifat) VALUES (?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("sss", $kode, $nama_kriteria, $sifat);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt->error . "</div>";
    }
}
?>

<h1>Tambah Kriteria Baru</h1>

<div class="form-container">
    <form action="tambah.php" method="post">
        <div class="form-group">
            <label for="kode">Kode Kriteria (contoh: C6, C7):</label>
            <input type="text" id="kode" name="kode" required>
        </div>
        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria:</label>
            <input type="text" id="nama_kriteria" name="nama_kriteria" required>
        </div>
        <div class="form-group">
            <label for="sifat">Sifat Kriteria:</label>
            <select id="sifat" name="sifat" required>
                <option value="benefit">Benefit (semakin besar semakin baik)</option>
                <option value="cost">Cost (semakin kecil semakin baik)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan Kriteria</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>