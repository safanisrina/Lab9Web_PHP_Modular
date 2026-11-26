
<?php
include "koneksi.php";

$error = "";

if (isset($_POST['submit'])) {

    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga_jual = (float) $_POST['harga_jual'];
    $harga_beli = (float) $_POST['harga_beli'];
    $stok = (int) $_POST['stok'];

    $gambar = "";

    if ($nama === "" || $harga_jual <= 0 ||
        $harga_beli <= 0 || $stok < 0) {

        $error = "Mohon isi data dengan benar.";

    } else {

        if (isset($_FILES['file_gambar']) &&
            $_FILES['file_gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

            $file = $_FILES['file_gambar'];

            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($file['error'] !== UPLOAD_ERR_OK ||
                !in_array($ext, $allowed) ||
                $file['size'] > 2 * 1024 * 1024) {

                $error = "Gambar harus JPG, JPEG, atau PNG maksimal 2 MB.";

            } else {

                $filename = uniqid('barang_') . '.' . $ext;
                $destination = __DIR__ . '/gambar/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $gambar = $filename;
                } else {
                    $error = "Gagal mengunggah gambar.";
                }
            }
        }

        if ($error === "") {

            $sql = "INSERT INTO data_barang
                    (nama, kategori, harga_jual, harga_beli, stok, gambar)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssddis",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Data gagal disimpan.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="container">

    <h1>Tambah Barang</h1>

    <?php if ($error): ?>
        <p class="pesan-error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="tambah.php"
          enctype="multipart/form-data">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama" required maxlength="30">
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" min="1" required>
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" min="1" required>
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok" min="0" required>
        </div>

        <div class="input">
            <label>File Gambar</label>
            <input type="file" name="file_gambar"
                   accept=".jpg,.jpeg,.png">
        </div>

        <button type="submit" name="submit" class="btn tambah">
            Simpan
        </button>

        <a href="index.php" class="btn kembali">Kembali</a>

    </form>

</div>

</body>
</html>
