<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

// Ambil semua data kriteria
$result = $koneksi->query("SELECT * FROM kriteria ORDER BY id_kriteria ASC");
?>

<h1>Kelola Data Kriteria</h1>
<p>Di halaman ini Anda dapat mengelola kriteria yang akan digunakan dalam perhitungan SPK.</p>
<a href="tambah.php" class="btn btn-success" style="margin-bottom: 20px;">+ Tambah Kriteria Baru</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Kriteria</th>
            <th>Sifat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php $nomor = 1; ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $nomor++ ?></td>
                <td><?= htmlspecialchars($row['kode']) ?></td>
                <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
                <td><?= ucfirst(htmlspecialchars($row['sifat'])) // ucfirst untuk membuat huruf pertama kapital ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id_kriteria'] ?>" class="btn">Edit</a>
                    <a href="hapus.php?id=<?= $row['id_kriteria'] ?>" class="btn btn-danger"
                        onclick="return confirm('PERINGATAN: Menghapus kriteria akan mempengaruhi data sub kriteria yang terhubung. Yakin ingin melanjutkan?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center;">Belum ada data kriteria.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>