<?php
require_once "koneksi.php";

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT produk.id_produk, kode_produk, nama_produk, nama_kategori, harga_beli, harga_jual, stok
        FROM produk JOIN kategori ON kategori.id_kategori = produk.id_kategori";

if ($q !== "") {
    $q_aman = str_replace(array("\\", "%", "_"), array("\\\\", "\\%", "\\_"), $q);
    $kata   = "%" . $q_aman . "%";
    $stmt = mysqli_prepare($koneksi, $sql . " WHERE kode_produk LIKE ? OR nama_produk LIKE ? ORDER BY id_produk DESC");
    mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, $sql . " ORDER BY id_produk DESC");
}

$jumlah_data = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lihat Stok</title>
</head>
<body>
<main>
    <h1>Stok Produk Petshop</h1>
    <?php if ($status === "hapus_sukses") { ?>
        <p>Data stok berhasil dihapus.</p>
    <?php } elseif ($status === "update_sukses") { ?>
        <p>Data stok berhasil diperbarui.</p>
    <?php } elseif ($status === "hapus_gagal") { ?>
        <p>Data stok gagal dihapus.</p>
    <?php } ?>

    <p><a href="form_stok.php">Input stok</a></p>
    <form method="get">
        <input type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Cari kode atau nama">
        <button>Cari</button>
    </form>

    <div>
    <table border="1" cellpadding="6">
        <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga beli</th><th>Harga jual</th><th>Stok</th><th>Aksi</th></tr>
        <?php while ($p = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= htmlspecialchars($p["kode_produk"]) ?></td>
            <td><?= htmlspecialchars($p["nama_produk"]) ?></td>
            <td><?= htmlspecialchars($p["nama_kategori"]) ?></td>
            <td>Rp <?= htmlspecialchars($p["harga_beli"]) ?></td>
            <td>Rp <?= htmlspecialchars($p["harga_jual"]) ?></td>
            <td><?= (int)$p["stok"] ?></td>
            <td>
                <a href="edit_stok.php?id=<?= (int)$p["id_produk"] ?>">Update</a>
                <a href="hapus_stok.php?id=<?= (int)$p["id_produk"] ?>"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        <?php if ($jumlah_data === 0) { ?>
        <tr><td colspan="7">Tidak ada data.</td></tr>
        <?php } ?>
    </table>
    </div>
</main>
</body>
</html>