<?php
include 'koneksi.php';
include 'cek_login.php';
include 'header.php';
include 'helper_nilai.php'; // Sertakan helper konversi nilai

// Ambil semua kriteria
$semua_kriteria = [];
$result_kriteria = $koneksi->query("SELECT * FROM kriteria ORDER BY id_kriteria");
while ($row = $result_kriteria->fetch_assoc()) {
    $semua_kriteria[$row['id_kriteria']] = $row;
}

// Ambil semua data prodi
$semua_prodi = [];
$result_prodi = $koneksi->query("SELECT * FROM prodi ORDER BY nama_prodi ASC");
while ($row = $result_prodi->fetch_assoc()) {
    $semua_prodi[] = $row;
}

// Ambil semua sub_kriteria untuk legenda dan max_nilai
$semua_sub_kriteria = [];
$max_nilai_kriteria = [];
$result_sub = $koneksi->query("SELECT * FROM sub_kriteria ORDER BY id_kriteria, nilai");
while($row = $result_sub->fetch_assoc()){
    $semua_sub_kriteria[$row['id_kriteria']][] = $row;
    if(!isset($max_nilai_kriteria[$row['id_kriteria']]) || $row['nilai'] > $max_nilai_kriteria[$row['id_kriteria']]){
        $max_nilai_kriteria[$row['id_kriteria']] = $row['nilai'];
    }
}

// Fungsi untuk menentukan warna berdasarkan skor
function getWarna($skor, $max_skor) {
    if ($max_skor == 0) return '#ecf0f1';
    $persentase = ($skor / $max_skor) * 100;
    if ($persentase > 66) {
        return '#d4edda'; // Hijau
    } elseif ($persentase > 33) {
        return '#fff3cd'; // Kuning
    } else {
        return '#f8d7da'; // Merah
    }
}
?>

<h1>Halaman Pengecekan Konversi Nilai Prodi</h1>
<p>Halaman ini menampilkan data asli dari setiap prodi beserta nilai skor hasil konversi yang diberi kode warna untuk kemudahan analisis.</p>

<h2>Legenda Aturan Konversi</h2>
<div class="form-container">
    <?php foreach($semua_kriteria as $id_k => $kriteria): ?>
        <p><strong><?= htmlspecialchars($kriteria['nama_kriteria']) ?> (<?= htmlspecialchars($kriteria['kode']) ?>):</strong></p>
        <ul style="margin-top: -10px;">
            <?php if(isset($semua_sub_kriteria[$id_k])): ?>
                <?php foreach($semua_sub_kriteria[$id_k] as $sub): ?>
                    <li>"<?= htmlspecialchars($sub['deskripsi']) ?>" &rarr; <strong>Nilai <?= $sub['nilai'] ?></strong></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Belum ada aturan sub-kriteria.</li>
            <?php endif; ?>
        </ul>
    <?php endforeach; ?>
</div>


<h2>Tabel Hasil Konversi</h2>
<table>
    <thead>
        <tr>
            <th rowspan="2" style="vertical-align: middle;">No</th>
            <th rowspan="2" style="vertical-align: middle;">Nama Program Studi</th>
            <?php foreach ($semua_kriteria as $kriteria) : ?>
                <th colspan="2" style="text-align: center;"><?= htmlspecialchars($kriteria['nama_kriteria']) ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach ($semua_kriteria as $kriteria) : ?>
                <th style="text-align: center;">Data Asli</th>
                <th style="text-align: center;">Nilai Skor</th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php $nomor = 1; ?>
        <?php foreach ($semua_prodi as $prodi) : ?>
            <tr>
                <td><?= $nomor++ ?></td>
                <td><strong><?= htmlspecialchars($prodi['nama_prodi']) ?></strong></td>
                
                <?php foreach ($semua_kriteria as $id_k => $kriteria) : ?>
                    <?php
                        $field_prodi = '';
                        switch ($kriteria['kode']) {
                            case 'C1': $field_prodi = 'akreditasi'; break;
                            case 'C2': $field_prodi = 'ukt'; break;
                            case 'C3': $field_prodi = 'daya_tampung'; break;
                            case 'C4': $field_prodi = 'jenjang'; break;
                            case 'C5': $field_prodi = 'jumlah_dosen'; break;
                        }

                        $data_asli = $prodi[$field_prodi];
                        $nilai_skor = getNilai($id_k, $data_asli, $koneksi);
                        $max_skor = $max_nilai_kriteria[$id_k] ?? 0;
                        $warna = getWarna($nilai_skor, $max_skor);
                        
                        $data_tampil = is_numeric($data_asli) && $data_asli > 1000 ? number_format($data_asli, 0, ',', '.') : htmlspecialchars($data_asli);
                    ?>
                    
                    <td style="text-align: center;"><?= $data_tampil ?></td>
                    <td style="text-align: center; background-color: <?= $warna ?>; font-weight: bold; font-size: 1.1em;">
                        <?= $nilai_skor ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>