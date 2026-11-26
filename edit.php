
<?php
require_once __DIR__ . '/../../config/database.php';

$error = "";

$id = isset($_GET['id']) ? (int) $_GET['id'] :
      (isset($_POST['id']) ? (int) $_POST['id'] : 0);

if ($id <= 0) {
    die("ID barang tidak valid.");
}

$sql = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga_jual = (float) $_POST['harga_jual'];
    $harga_beli = (float) $_POST['harga_beli'];
    $stok = (int) $_POST['stok'];

    if ($nama === "" || $harga_jual <= 0 ||
        $harga_beli <= 0 || $stok < 0) {
        $error = "Mohon isi data dengan benar.";
    } else {
        $gambar = $data['gambar'];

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
                $destination = __DIR__ . '/../../gambar/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $gambar = $filename;

                    if (!empty($data['gambar'])) {
                        $oldPath = __DIR__ . '/../../gambar/' .
                                   basename($data['gambar']);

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
                    nama = ?, kategori = ?, harga_jual = ?,
                    harga_beli = ?, stok = ?, gambar = ?
                    WHERE id_barang = ?";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param(
                $stmt, "ssddisi",
                $nama, $kategori, $harga_jual,
                $harga_beli, $stok, $gambar, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?page=barang/list");
                exit;
            } else {
                $error = "Data gagal diperbarui.";
            }
        }
    }
}
?>

<section class="content">
    <h2>Ubah Barang</h2>

    <?php if ($error): ?>
        <p class="pesan-error"><?= e($error); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= (int) $data['id_barang']; ?>">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama"
                   value="<?= e($data['nama']); ?>"
                   required maxlength="30">
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori" required>
                <?php
                $kategoriList = ['Komputer', 'Elektronik', 'Hand Phone'];
                foreach ($kategoriList as $kategori):
                ?>
                    <option value="<?= e($kategori); ?>"
                        <?= $data['kategori'] == $kategori ? 'selected' : ''; ?>>
                        <?= e($kategori); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual"
                   value="<?= e((string) $data['harga_jual']); ?>"
                   min="1" required>
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli"
                   value="<?= e((string) $data['harga_beli']); ?>"
                   min="1" required>
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?= (int) $data['stok']; ?>"
                   min="0" required>
        </div>

        <div class="input">
            <label>Gambar Saat Ini</label>
            <?php if (!empty($data['gambar']) &&
                file_exists(__DIR__ . '/../../gambar/' . basename($data['gambar']))): ?>
                <img class="gambar"
                     src="gambar/<?= e(basename($data['gambar'])); ?>"
                     alt="Gambar barang">
            <?php else: ?>
                <p>Tidak ada gambar.</p>
            <?php endif; ?>
        </div>

        <div class="input">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="file_gambar" accept=".jpg,.jpeg,.png">
        </div>

        <button type="submit" name="submit" class="btn tambah">
            Simpan Perubahan
        </button>

        <a href="index.php?page=barang/list" class="btn kembali">Kembali</a>
    </form>
</section>
