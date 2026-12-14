<?php

require_once "koneksi.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];
$nama_lengkap = $_POST['nama_lengkap'];

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, email, password, role, nama_lengkap) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash, $role, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "user";
} else {
    echo "Gagal" . mysqli_stmt_error($stmt);
}