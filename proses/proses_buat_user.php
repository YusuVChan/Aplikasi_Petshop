<?php

require_once "../config/koneksi.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role']??'user';

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hash, $role );

if (mysqli_stmt_execute($stmt)) {
    echo "user";
} else {
    echo "Gagal" . mysqli_stmt_error($stmt);
}