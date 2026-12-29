<?php
if (isset($_GET["id"])) {
    require_once "koneksi.php";

    $id = (int)$_GET["id"];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_stok.php?status=hapus_sukses");
        exit;
    }
    header("Location: data_stok.php?status=hapus_gagal");
    exit;
}
header("Location: data_stok.php");
exit;