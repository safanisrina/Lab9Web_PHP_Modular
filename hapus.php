
<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil nama gambar sebelum data dihapus
$sql = "SELECT gambar FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if ($data) {

    $sql = "DELETE FROM data_barang WHERE id_barang = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        // Hapus file gambar jika ada
        if (!empty($data['gambar'])) {

            $path = __DIR__ . '/gambar/' .
                    basename($data['gambar']);

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}

header("Location: index.php");
exit;
?>
