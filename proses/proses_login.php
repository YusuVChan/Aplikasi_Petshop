<?php

require_once '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    session_start();
    $_SESSION['user'] = $user;
    if ($user['role'] === 'admin') {
        header("Location: ../pages/admin/admin.php");
        exit();
    } else {
        header("Location: ../pages/admin/dashboard.php");
        exit();
    }
} else {
    echo "username atau password salah";
}
