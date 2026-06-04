<?php
require_once '../config/session.php';
session_destroy();
header("Location: ../pages/login.php");
exit;
?>
