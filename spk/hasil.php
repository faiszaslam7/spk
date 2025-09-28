<?php
include 'koneksi.php';
include 'cek_login.php';
include 'header.php';

$$id_user_login = $_SESSION['id_user'];
$role_user = $_SESSION['role'];

if ($role_user == 'admin') {
    // Admin bisa lihat semua
    $stmt = $koneksi->prepare("SELECT h.*, u.username FROM hasil h LEFT JOIN user u ON h.id_user = u.id_user ORDER BY h.id DESC");
} else {
    // User hanya lihat miliknya
    $stmt = $koneksi->prepare("SELECT * FROM hasil WHERE id_user = ? ORDER BY id DESC");
    $stmt->bind_param("i", $id_user_login);
}
$stmt->execute();
$result = $stmt->get_result();
// Tampilkan kolom username jika admin
?>
<h1>Riwayat Hasil Perankingan</h1>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>B. C1</th>
            <th>B. C2</th>
            <th>B. C3</th>
            <th>B. C4</th>
            <th>B. C5</th>
            <th>Rekomendasi 1</th>
            <th>Rekomendasi 2</th>
            <th>Rekomendasi 3</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= $row['bobot_c1'] ?></td>
            <td><?= $row['bobot_c2'] ?></td>
            <td><?= $row['bobot_c3'] ?></td>
            <td><?= $row['bobot_c4'] ?></td>
            <td><?= $row['bobot_c5'] ?></td>
            <td><?= htmlspecialchars($row['rekomendasi1']) ?></td>
            <td><?= htmlspecialchars($row['rekomendasi2']) ?></td>
            <td><?= htmlspecialchars($row['rekomendasi3']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>