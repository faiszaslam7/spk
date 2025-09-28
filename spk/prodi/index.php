<?php
include '../koneksi.php';
include '../cek_admin.php'; // Pakai ../ karena beda folder
include '../header.php';

// Ambil semua data prodi dari database
$result = $koneksi->query("SELECT * FROM prodi ORDER BY id_prodi DESC");
?>

<h1>Kelola Data Program Studi</h1>
<p>Di halaman ini Anda dapat menambah, mengubah, atau menghapus data program studi.</p>
<a href="tambah.php" class="btn btn-success" style="margin-bottom: 20px;">+ Tambah Prodi Baru</a>

<table>
    <thead>
        <tr>
            <th>No</th> <th>Nama Prodi</th>
            <th>Akreditasi</th>
            <th>UKT (Rp)</th>
            <th>Jumlah Dosen</th>
            <th>Jenjang</th>
            <th>Daya Tampung</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php $nomor = 1; // PERUBAHAN 2: Inisialisasi variabel nomor ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $nomor++ ?></td> <td><?= htmlspecialchars($row['nama_prodi']) ?></td>
                <td><?= htmlspecialchars($row['akreditasi']) ?></td>
                <td><?= number_format($row['ukt'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($row['jumlah_dosen']) ?></td>
                <td><?= htmlspecialchars($row['jenjang']) ?></td>
                <td><?= htmlspecialchars($row['daya_tampung']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id_prodi'] ?>" class="btn">Edit</a>
                    <a href="hapus.php?id=<?= $row['id_prodi'] ?>" class="btn btn-danger"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center;">Belum ada data program studi.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include '../footer.php'; ?>