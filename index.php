<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/helpers/functions.php';

// Menentukan halaman yang akan dibuka
$page = $_GET['page'] ?? 'dashboard';

// Daftar halaman yang diizinkan
$pages = [
    'dashboard'    => __DIR__ . '/views/dashboard.php',
    'profil'       => __DIR__ . '/views/profil.php',
    'kontak'       => __DIR__ . '/views/kontak.php',
    'barang/list'  => __DIR__ . '/modules/barang/list.php',
    'barang/add'   => __DIR__ . '/modules/barang/add.php',
    'barang/edit'  => __DIR__ . '/modules/barang/edit.php',
    'barang/delete'=> __DIR__ . '/modules/barang/delete.php'
];

// Memeriksa apakah halaman tersedia
if (!is_string($page) || !array_key_exists($page, $pages)) {
    http_response_code(404);
    $pageFile = __DIR__ . '/views/404.php';
} else {
    $pageFile = $pages[$page];
}

// Menampung output halaman agar proses redirect tetap bisa berjalan
ob_start();
include $pageFile;
$content = ob_get_clean();

// Menampilkan template utama
include __DIR__ . '/views/header.php';

echo $content;

include __DIR__ . '/views/footer.php';
?>
