<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

$id = $_GET['id'];

// Ambil data kriteria yang akan diedit
$stmt_select = $koneksi->prepare("SELECT * FROM kriteria WHERE id_kriteria = ?");
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$kriteria = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode          = $_POST['kode'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $sifat         = $_POST['sifat'];

    $sql = "UPDATE kriteria SET kode=?, nama_kriteria=?, sifat=? WHERE id_kriteria=?";
    
    $stmt_update = $koneksi->prepare($sql);
    $stmt_update->bind_param("sssi", $kode, $nama_kriteria, $sifat, $id);

    if ($stmt_update->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt_update->error . "</div>";
    }
}
?>

<h1>Edit Kriteria</h1>

<div class="form-container">
    <form action="edit.php?id=<?= $id ?>" method="post">
        <div class="form-group">
            <label for="kode">Kode Kriteria:</label>
            <input type="text" id="kode" name="kode" value="<?= htmlspecialchars($kriteria['kode']) ?>" required>
        </div>
        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria:</label>
            <input type="text" id="nama_kriteria" name="nama_kriteria" value="<?= htmlspecialchars($kriteria['nama_kriteria']) ?>" required>
        </div>
        <div class="form-group">
            <label for="sifat">Sifat Kriteria:</label>
            <select id="sifat" name="sifat" required>
                <option value="benefit" <?= ($kriteria['sifat'] == 'benefit') ? 'selected' : '' ?>>Benefit (semakin besar semakin baik)</option>
                <option value="cost" <?= ($kriteria['sifat'] == 'cost') ? 'selected' : '' ?>>Cost (semakin kecil semakin baik)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update Kriteria</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>