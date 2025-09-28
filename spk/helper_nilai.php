<?php
// helper_nilai.php (Versi Perbaikan untuk Akreditasi 'B')

function getNilai($id_kriteria, $value, $koneksi) {
    static $sub_kriteria_cache = [];

    if (empty($sub_kriteria_cache)) {
        $result = $koneksi->query("SELECT * FROM sub_kriteria");
        while ($row = $result->fetch_assoc()) {
            $sub_kriteria_cache[$row['id_kriteria']][] = $row;
        }
    }

    if (!isset($sub_kriteria_cache[$id_kriteria])) {
        return 0;
    }

    $aturan_konversi = $sub_kriteria_cache[$id_kriteria];

    foreach ($aturan_konversi as $aturan) {
        $deskripsi = $aturan['deskripsi'];
        $nilai_sub = $aturan['nilai'];

        if (strpos($deskripsi, '-') !== false) {
            list($min, $max) = explode('-', $deskripsi);
            if ($value >= (int)$min && $value <= (int)$max) {
                return $nilai_sub;
            }
        }
        elseif (strpos($deskripsi, '<') !== false) {
            $batas = (int)str_replace('<', '', $deskripsi);
            if ($value < $batas) {
                return $nilai_sub;
            }
        }
        elseif (strpos($deskripsi, '>') !== false) {
            $batas = (int)str_replace('>', '', $deskripsi);
            if ($value > $batas) {
                return $nilai_sub;
            }
        }
        // =============================================================
        // BAGIAN YANG DIPERBAIKI ADA DI BAWAH INI
        // =============================================================
        else {
            $value_clean = trim(strtolower($value));
            $deskripsi_clean = trim(strtolower($deskripsi));
            
            // Penanganan khusus untuk data yang tidak konsisten
            if ($value_clean == 'baik sekal') $value_clean = 'baik sekali';

            // Logika baru yang lebih fleksibel untuk 'B' dan 'Baik'
            if ($deskripsi_clean == 'b' && $value_clean == 'b') {
                return $nilai_sub;
            }
            if ($deskripsi_clean == 'baik' && ($value_clean == 'baik' || $value_clean == 'b')) {
                return $nilai_sub;
            }
             if ($deskripsi_clean == 'baik/b' && ($value_clean == 'baik' || $value_clean == 'b')) {
                return $nilai_sub;
            }

            // Perbandingan umum untuk kasus lain (e.g., 'Unggul', 'S1')
            if ($value_clean == $deskripsi_clean) {
                return $nilai_sub;
            }
        }
    }

    return 0; // Jika tidak ada aturan yang cocok
}