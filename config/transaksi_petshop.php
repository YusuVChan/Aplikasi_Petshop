<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$dbname = "transaksi_petshop";

$koneksi = mysqli_connect($host, $username, $password, $dbname);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . htmlspecialchars(mysqli_connect_error()));
} else {

echo "Koneksi ke database berhasil.";
    
}


?>