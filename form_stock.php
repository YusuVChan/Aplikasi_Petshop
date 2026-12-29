<?php
require_once "koneksi.php";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$p = ["kode_produk" => "", "nama_produk" => "", "id_kategori" => "", "harga_beli" => "", "harga_jual" => "", "stok" => ""];
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Stok</title>
</head>
<body>
<main>
    <h1>Input Stok</h1>
    <?php if ($status === "sukses") { ?>
        <p>Data stok berhasil disimpan.</p>
    <?php } ?>
    <form method="post" action="proses_stok.php">
        <p><label>Kode produk <input name="kode_produk" maxlength="30" value="<?= htmlspecialchars($p["kode_produk"]) ?>" required></label></p>
        <p><label>Nama produk <input name="nama_produk" maxlength="150" value="<?= htmlspecialchars($p["nama_produk"]) ?>" required></label></p>
        <p><label>Kategori
            <select name="id_kategori" required>
                <option value="">Pilih kategori</option>
                <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                    <option value="<?= (int)$k["id_kategori"] ?>" <?= $k["id_kategori"] == $p["id_kategori"] ? "selected" : "" ?>><?= htmlspecialchars($k["nama_kategori"]) ?></option>
                <?php } ?>
            </select>
        </label></p>
        <p><label>Harga beli <input type="number" name="harga_beli" min="0" value="<?= htmlspecialchars($p["harga_beli"]) ?>" required></label></p>
        <p><label>Harga jual <input type="number" name="harga_jual" min="0" value="<?= htmlspecialchars($p["harga_jual"]) ?>" required></label></p>
        <p><label>Stok <input type="number" name="stok" min="0" value="<?= htmlspecialchars($p["stok"]) ?>" required></label></p>
        <button>Simpan</button>
        <a href="data_stok.php">Batal</a>
    </form>
</main>
</body>
</html>