<?php
require_once "koneksi.php";

$id_kategori = isset($_GET["kategori"]) ? (int)$_GET["kategori"] : 0;

$sql = "SELECT produk.id_produk, nama_produk, nama_kategori, harga_jual, stok
        FROM produk JOIN kategori ON kategori.id_kategori = produk.id_kategori
        WHERE ? = 0 OR produk.id_kategori = ?
        ORDER BY id_produk DESC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id_kategori, $id_kategori);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah_data = mysqli_num_rows($hasil);

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Produk</title>
</head>
<body>
    <h2>Edit Data Produk</h2>
    <p><a href="data_stok.php">Kembali ke lihat stok</a></p>

    <form method="get" action="edit_data.php">
        <button type="submit" name="kategori" value="0">Semua</button>
        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
            <button type="submit" name="kategori" value="<?= (int)$k["id_kategori"] ?>">
                <?= htmlspecialchars($k["nama_kategori"]) ?>
            </button>
        <?php } ?>
    </form>

    <?php if ($jumlah_data === 0) { ?>
        <p>Tidak ada data.</p>
    <?php } else { ?>
        <table width="100%" cellspacing="12" cellpadding="12">
            <tr>
            <?php $no = 0; ?>
            <?php while ($p = mysqli_fetch_assoc($hasil)) { ?>
                <?php if ($no > 0 && $no % 3 === 0) { ?>
                    </tr><tr>
                <?php } ?>
                <td width="33%" valign="top">
                    <fieldset>
                        <legend><?= htmlspecialchars($p["nama_kategori"]) ?></legend>
                        <h3><?= htmlspecialchars($p["nama_produk"]) ?></h3>
                        <p>Stok: <?= (int)$p["stok"] ?></p>
                        <p>Harga: Rp <?= htmlspecialchars($p["harga_jual"]) ?></p>
                        <form method="get" action="edit_stok.php" align="right">
                            <input type="hidden" name="id" value="<?= (int)$p["id_produk"] ?>">
                            <p align="right"><button type="submit">Edit</button></p>
                        </form>
                    </fieldset>
                </td>
                <?php $no++; ?>
            <?php } ?>
            </tr>
        </table>
    <?php } ?>
</body>
</html>