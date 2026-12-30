<?php

function apakahSudahLogin() {
    if (!isset($_SESSION['username'])) {
        header("Location: pages/auth/login.php");
        exit();
    }
}






