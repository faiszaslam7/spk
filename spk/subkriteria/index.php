<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

// Ambil semua data kriteria untuk pengelompokan
$sql = "SELECT sk.*, k.nama_kriteria, k.kode 
        FROM sub_kriteria sk 
        JOIN kriteria k ON sk.id_kriteria = k.id_kriteria 
        ORDER BY k.id_kriteria ASC, sk.nilai ASC";
$result = $koneksi->query($sql);

// Kelompokkan hasil berdasarkan kriteria
$grouped_sub_kriteria = [];
while ($row = $result->fetch_assoc()) {
    $grouped_sub_kriteria[$row['nama_kriteria']][] = $row;
}
?>

<h1>Kelola Data Sub Kriteria</h1>
<p>Sub kriteria adalah aturan untuk mengubah data kualitatif atau rentang angka menjadi skor numerik.</p>
<a href="tambah.php" class="btn btn-success" style="margin-bottom: 20px;">+ Tambah Sub Kriteria Baru</a>

<?php if (!empty($grouped_sub_kriteria)): ?>
    <?php foreach ($grouped_sub_kriteria as $nama_kriteria => $sub_kriterias): ?>
        <h3>Kriteria: <?= htmlspecialchars($nama_kriteria) ?> (<?= htmlspecialchars($sub_kriterias[0]['kode']) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Deskripsi Aturan</th>
                    <th>Nilai Skor</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $nomor = 1; ?>
                <?php foreach ($sub_kriterias as $row): ?>
                <tr>
                    <td width="5%"><?= $nomor++ ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                    <td width="15%"><?= htmlspecialchars($row['nilai']) ?></td>
                    <td width="20%">
                        <a href="edit.php?id=<?= $row['id_sub'] ?>" class="btn">Edit</a>
                        <a href="hapus.php?id=<?= $row['id_sub'] ?>" class="btn btn-danger"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align: center;">Belum ada data sub kriteria. Silakan tambahkan terlebih dahulu.</p>
<?php endif; ?>

<?php include '../footer.php'; ?>