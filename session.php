<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /sipemas_v2/pages/login.php");
        exit;
    }
}

function cekRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: /sipemas_v2/pages/login.php?error=akses_ditolak");
        exit;
    }
}
?>
