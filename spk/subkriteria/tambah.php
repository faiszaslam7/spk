<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

// Ambil data kriteria untuk dropdown
$kriteria_result = $koneksi->query("SELECT * FROM kriteria ORDER BY id_kriteria");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kriteria = $_POST['id_kriteria'];
    $deskripsi   = $_POST['deskripsi'];
    $nilai       = $_POST['nilai'];

    $sql = "INSERT INTO sub_kriteria (id_kriteria, deskripsi, nilai) VALUES (?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("isi", $id_kriteria, $deskripsi, $nilai);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt->error . "</div>";
    }
}
?>

<h1>Tambah Sub Kriteria Baru</h1>

<div class="form-container">
    <form action="tambah.php" method="post">
        <div class="form-group">
            <label for="id_kriteria">Pilih Kriteria Induk:</label>
            <select id="id_kriteria" name="id_kriteria" required>
                <option value="">-- Pilih Kriteria --</option>
                <?php while($k = $kriteria_result->fetch_assoc()): ?>
                    <option value="<?= $k['id_kriteria'] ?>">
                        <?= htmlspecialchars($k['nama_kriteria']) ?> (<?= htmlspecialchars($k['kode']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi Aturan (contoh: Unggul, >300, 100-199):</label>
            <input type="text" id="deskripsi" name="deskripsi" required>
        </div>
        <div class="form-group">
            <label for="nilai">Nilai Skor:</label>
            <input type="number" id="nilai" name="nilai" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan Aturan</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>