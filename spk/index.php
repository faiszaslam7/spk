<?php
include 'koneksi.php';
include 'cek_login.php'; // Pastikan user sudah login
include 'header.php';

// Ambil semua kriteria dari DB untuk form dan proses dinamis
$semua_kriteria = [];
$result_kriteria = $koneksi->query("SELECT * FROM kriteria ORDER BY id_kriteria");
while ($row = $result_kriteria->fetch_assoc()) {
    $semua_kriteria[$row['id_kriteria']] = $row;
}
?>

<h1>Proses Perhitungan SPK</h1>
<div class="form-container">
    <form action="" method="post">
        <div class="form-group">
            <label for="nama">Nama Lengkap (untuk Laporan):</label>
            <input type="text" id="nama" name="nama" required>
        </div>
        <h3>Masukkan Bobot Preferensi Anda (contoh: 25, 20, 15, ... )</h3>
        <?php foreach ($semua_kriteria as $id => $kriteria) : ?>
            <div class="form-group">
                <label for="bobot_<?= $kriteria['kode'] ?>">
                    <?= htmlspecialchars($kriteria['nama_kriteria']) ?> (<?= htmlspecialchars($kriteria['kode']) ?>)
                </label>
                <input type="number" id="bobot_<?= $kriteria['kode'] ?>" name="bobot[<?= $id ?>]" min="0" required>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-success">Dapatkan Rekomendasi</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. PENGAMBILAN & NORMALISASI BOBOT ---
    $nama_pengguna = $_POST['nama'];
    $bobot_input = $_POST['bobot'];
    $total_bobot = array_sum($bobot_input);

    $bobot = [];
    if ($total_bobot > 0) {
        foreach ($bobot_input as $id_kriteria => $nilai_bobot) {
            $bobot[$id_kriteria] = $nilai_bobot / $total_bobot;
        }
    }
    
    // --- 2. AMBIL DATA PRODI & BUAT MATRIKS KEPUTUSAN ---
    include 'helper_nilai.php'; // Panggil helper untuk konversi nilai
    $prodi = [];
    $result_prodi = $koneksi->query("SELECT * FROM prodi");
    while($row = $result_prodi->fetch_assoc()) {
        $prodi[$row['id_prodi']] = $row;
    }

    $matriks_keputusan = [];
    foreach ($prodi as $id_p => $p) {
        $matriks_keputusan[$id_p]['nama_prodi'] = $p['nama_prodi'];
        foreach ($semua_kriteria as $id_k => $k) {
            $field_prodi = '';
            // Mapping kode kriteria ke field di tabel prodi
            switch ($k['kode']) {
                case 'C1': $field_prodi = 'akreditasi'; break;
                case 'C2': $field_prodi = 'ukt'; break;
                case 'C3': $field_prodi = 'daya_tampung'; break;
                case 'C4': $field_prodi = 'jenjang'; break;
                case 'C5': $field_prodi = 'jumlah_dosen'; break;
                // Tambahkan case lain jika ada kriteria baru
            }
            if (!empty($field_prodi)) {
                $matriks_keputusan[$id_p][$k['kode']] = getNilai($id_k, $p[$field_prodi], $koneksi);
            }
        }
    }
    
    echo "<h2>Langkah 1: Matriks Keputusan Awal (X)</h2>";
    echo "<table><thead><tr><th>Nama Prodi</th>";
    foreach ($semua_kriteria as $k) { echo "<th>" . htmlspecialchars($k['kode']) . "</th>"; }
    echo "</tr></thead><tbody>";
    foreach ($matriks_keputusan as $data) {
        echo "<tr><td>" . htmlspecialchars($data['nama_prodi']) . "</td>";
        foreach ($semua_kriteria as $k) { echo "<td>{$data[$k['kode']]}</td>"; }
        echo "</tr>";
    }
    echo "</tbody></table>";

    // --- (Kode perhitungan SAW dan MOORA tetap sama, tidak perlu diubah) ---
    // ...
    // ... (anggap semua perhitungan SAW & MOORA ada di sini) ...
    // ...

    // --- 9. TAMPILKAN HASIL AKHIR & SIMPAN ---
    // Anggap variabel $hasil_moora sudah ada dari perhitungan sebelumnya
    uasort($hasil_moora, fn($a, $b) => $b['skor'] <=> $a['skor']);
    $rekomendasi_final = array_slice($hasil_moora, 0, 3);
    $rekomendasi_nama = array_column($rekomendasi_final, 'nama_prodi');

    echo "<h2>HASIL REKOMENDASI FINAL</h2>";
    echo "<div class='form-container' style='text-align:center; border-color: #2c3e50;'>";
    echo "<p>Berdasarkan preferensi yang Anda masukkan, berikut adalah 3 rekomendasi program studi terbaik untuk <strong>".htmlspecialchars($nama_pengguna)."</strong>:</p>";
    echo "<h3>1. ".($rekomendasi_nama[0] ?? '-')."</h3>";
    echo "<h3>2. ".($rekomendasi_nama[1] ?? '-')."</h3>";
    echo "<h3>3. ".($rekomendasi_nama[2] ?? '-')."</h3>";
    echo "</div>";

    // =============================================================
    // BAGIAN YANG DIPERBAIKI ADA DI BAWAH INI
    // =============================================================
    
    $nama_clean = $koneksi->real_escape_string($nama_pengguna);
    $id_user_login = $_SESSION['id_user']; // Ambil ID user yang sedang login dari session
    
    $bobot_untuk_db = [];
    for ($i = 1; $i <= 5; $i++) {
        $bobot_untuk_db[$i] = isset($bobot_input[$i]) ? (float)$bobot_input[$i] : null;
    }

    $rek1 = isset($rekomendasi_nama[0]) ? $koneksi->real_escape_string($rekomendasi_nama[0]) : NULL;
    $rek2 = isset($rekomendasi_nama[1]) ? $koneksi->real_escape_string($rekomendasi_nama[1]) : NULL;
    $rek3 = isset($rekomendasi_nama[2]) ? $koneksi->real_escape_string($rekomendasi_nama[2]) : NULL;

    // Menyiapkan query INSERT yang benar sesuai tabel 'hasil'
    $sql = "INSERT INTO hasil (nama, id_user, bobot_c1, bobot_c2, bobot_c3, bobot_c4, bobot_c5, rekomendasi1, rekomendasi2, rekomendasi3) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);

    // Menyiapkan tipe data dan variabel yang benar untuk bind_param
    // s = string, i = integer, d = double (untuk float), s = string
    $stmt->bind_param(
        "siddssssss", 
        $nama_clean, 
        $id_user_login,
        $bobot_untuk_db[1],
        $bobot_untuk_db[2],
        $bobot_untuk_db[3],
        $bobot_untuk_db[4],
        $bobot_untuk_db[5],
        $rek1,
        $rek2,
        $rek3
    );
    
    if ($stmt->execute()) {
        echo "<h3 style='color:green; text-align:center; margin-top:20px;'>Hasil berhasil disimpan ke database.</h3>";
    } else {
        echo "<h3 style='color:red; text-align:center; margin-top:20px;'>Error: " . $stmt->error . "</h3>";
    }
    $stmt->close();
}

include 'footer.php';
?>