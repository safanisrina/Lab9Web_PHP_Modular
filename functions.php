<?php

// 1. Mengubah angka menjadi format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 2. Menghitung diskon
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

// 3. Memvalidasi alamat email
function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 4. Meringkas teks
function ringkasTeks(string $teks, int $batas = 50): string {
    if (strlen($teks) <= $batas) {
        return $teks;
    }

    return substr($teks, 0, $batas) . '...';
}

// 5. Mengamankan teks sebelum ditampilkan ke HTML
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

function konversiCelciusKeFahrenheit(float $c): float {
    return ($c * 9 / 5) + 32;
}

function tentukanStatusNilai(float $nilai): string {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 65) {
        return "C";
    } elseif ($nilai >= 50) {
        return "D";
    } else {
        return "E";
    }
}

function hitungTotal(float $harga, int $jumlah): float {
    return $harga * $jumlah;
}

?>
