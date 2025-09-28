<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

$id = $_GET['id'];

// Ambil data kriteria untuk dropdown
$kriteria_result = $koneksi->query("SELECT * FROM kriteria ORDER BY id_kriteria");

// Ambil data sub_kriteria yang akan diedit
$stmt_select = $koneksi->prepare("SELECT * FROM sub_kriteria WHERE id_sub = ?");
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$sub_kriteria = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kriteria = $_POST['id_kriteria'];
    $deskripsi   = $_POST['deskripsi'];
    $nilai       = $_POST['nilai'];

    $sql = "UPDATE sub_kriteria SET id_kriteria=?, deskripsi=?, nilai=? WHERE id_sub=?";
    
    $stmt_update = $koneksi->prepare($sql);
    $stmt_update->bind_param("isii", $id_kriteria, $deskripsi, $nilai, $id);

    if ($stmt_update->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "<div style='color: red;'>Error: " . $stmt_update->error . "</div>";
    }
}
?>

<h1>Edit Sub Kriteria</h1>

<div class="form-container">
    <form action="edit.php?id=<?= $id ?>" method="post">
        <div class="form-group">
            <label for="id_kriteria">Pilih Kriteria Induk:</label>
            <select id="id_kriteria" name="id_kriteria" required>
                <option value="">-- Pilih Kriteria --</option>
                <?php while($k = $kriteria_result->fetch_assoc()): ?>
                    <option value="<?= $k['id_kriteria'] ?>" <?= ($sub_kriteria['id_kriteria'] == $k['id_kriteria']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kriteria']) ?> (<?= htmlspecialchars($k['kode']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi Aturan:</label>
            <input type="text" id="deskripsi" name="deskripsi" value="<?= htmlspecialchars($sub_kriteria['deskripsi']) ?>" required>
        </div>
        <div class="form-group">
            <label for="nilai">Nilai Skor:</label>
            <input type="number" id="nilai" name="nilai" value="<?= htmlspecialchars($sub_kriteria['nilai']) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update Aturan</button>
        <a href="index.php" class="btn" style="background-color: #7f8c8d;">Batal</a>
    </form>
</div>

<?php include '../footer.php'; ?>