
<?php
include "koneksi.php";

$error = "";

if (isset($_POST['submit'])) {

    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga_jual = (float) $_POST['harga_jual'];
    $harga_beli = (float) $_POST['harga_beli'];
    $stok = (int) $_POST['stok'];

    if ($nama === "" || $harga_jual <= 0 ||
        $harga_beli <= 0 || $stok < 0) {

        $error = "Mohon isi data dengan benar.";

    } else {

        $sql = "SELECT gambar FROM data_barang WHERE id_barang = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $lama = mysqli_fetch_assoc($result);

        if (!$lama) {
            die("Data barang tidak ditemukan.");
        }

        $gambar = $lama['gambar'];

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

                    if (!empty($lama['gambar'])) {
                        $oldPath = __DIR__ . '/gambar/' .
                                   basename($lama['gambar']);

                        if (is_file($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                } else {
                    $error = "Gagal mengunggah gambar.";
                }
            }
        }

        if ($error === "") {

            $sql = "UPDATE data_barang SET
                    nama = ?,
                    kategori = ?,
                    harga_jual = ?,
                    harga_beli = ?,
                    stok = ?,
                    gambar = ?
                    WHERE id_barang = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssddisi",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Data gagal diperbarui.";
            }
        }
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] :
      (isset($_POST['id']) ? (int) $_POST['id'] : 0);

$sql = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Barang</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="container">

    <h1>Ubah Barang</h1>

    <?php if ($error): ?>
        <p class="pesan-error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="ubah.php"
          enctype="multipart/form-data">

        <input type="hidden" name="id"
               value="<?= $data['id_barang']; ?>">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama"
                   value="<?= htmlspecialchars($data['nama']); ?>"
                   required maxlength="30">
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori" required>
                <?php
                $kategoriList = ['Komputer', 'Elektronik', 'Hand Phone'];
                foreach ($kategoriList as $kategori):
                ?>
                    <option value="<?= $kategori; ?>"
                        <?= $data['kategori'] == $kategori ?
                            'selected' : ''; ?>>
                        <?= $kategori; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual"
                   value="<?= $data['harga_jual']; ?>"
                   min="1" required>
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli"
                   value="<?= $data['harga_beli']; ?>"
                   min="1" required>
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?= $data['stok']; ?>"
                   min="0" required>
        </div>

        <div class="input">
            <label>Gambar Saat Ini</label>

            <?php if (!empty($data['gambar']) &&
                file_exists(__DIR__ . '/gambar/' .
                basename($data['gambar']))): ?>

                <img class="gambar"
                     src="gambar/<?= htmlspecialchars(basename($data['gambar'])); ?>"
                     alt="Gambar barang">

            <?php else: ?>

                <p>Tidak ada gambar.</p>

            <?php endif; ?>
        </div>

        <div class="input">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="file_gambar"
                   accept=".jpg,.jpeg,.png">
        </div>

        <button type="submit" name="submit" class="btn tambah">
            Simpan Perubahan
        </button>

        <a href="index.php" class="btn kembali">Kembali</a>

    </form>

</div>

</body>
</html>
