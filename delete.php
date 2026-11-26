<?php
require_once __DIR__ . '/../../config/database.php';

// Penghapusan hanya boleh melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?page=barang/list");
    exit;
}

// Memeriksa CSRF token
if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit("Permintaan tidak valid.");
}

// Memeriksa ID barang
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php?page=barang/list");
    exit;
}

// Mengambil nama gambar barang
$sql = "SELECT gambar FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Menghapus data barang
if ($data) {
    $sql = "DELETE FROM data_barang WHERE id_barang = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        if (!empty($data['gambar'])) {
            $path = __DIR__ . '/../../gambar/' .
                    basename($data['gambar']);

            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    mysqli_stmt_close($stmt);
}

header("Location: index.php?page=barang/list");
exit;
?>

