<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_stok.php");
    exit;
}

$kode     = trim($_POST["kode_produk"] ?? "");
$nama     = trim($_POST["nama_produk"] ?? "");
$kategori = (int)($_POST["id_kategori"] ?? 0);
$beli     = trim($_POST["harga_beli"] ?? "");
$jual     = trim($_POST["harga_jual"] ?? "");
$stok     = trim($_POST["stok"] ?? "");

$errors = array();
if ($kode === "") $errors[] = "Kode produk tidak boleh kosong.";
elseif (strlen($kode) > 30) $errors[] = "Kode produk maksimal 30 karakter.";
if ($nama === "") $errors[] = "Nama produk tidak boleh kosong.";
elseif (strlen($nama) > 150) $errors[] = "Nama produk maksimal 150 karakter.";
if ($kategori <= 0) $errors[] = "Kategori wajib dipilih.";
if (!ctype_digit($beli)) $errors[] = "Harga beli hanya boleh berisi angka.";
if (!ctype_digit($jual)) $errors[] = "Harga jual hanya boleh berisi angka.";
if (!ctype_digit($stok)) $errors[] = "Stok hanya boleh berisi angka.";

if (empty($errors)) {
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO produk (kode_produk, nama_produk, id_kategori, harga_beli, harga_jual, stok)
         VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssissi", $kode, $nama, $kategori, $beli, $jual, $stok);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: form_stok.php?status=sukses");
        exit;
    }
    $errors[] = mysqli_stmt_error($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Gagal Disimpan</title>
</head>
<body>
    <h1>Data Gagal Disimpan</h1>
    <ul>
        <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
        <?php } ?>
    </ul>
    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>