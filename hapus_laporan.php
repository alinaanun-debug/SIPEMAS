<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin(); cekRole('admin');
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn,"DELETE FROM laporan_pengaduan WHERE id_laporan=$id");
}
header("Location: dashboard_admin.php?msg=hapus_laporan");
exit;
?>
