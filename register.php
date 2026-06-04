<?php
require_once '../config/session.php';
require_once '../config/db.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_depan  = trim($_POST['nama_depan']);
    $nama_belakang = trim($_POST['nama_belakang']);
    $nama        = $nama_depan . ' ' . $nama_belakang;
    $username    = trim($_POST['username']);
    $nomor_hp    = trim($_POST['nomor_hp']);
    $alamat      = trim($_POST['alamat']);
    $id_rt       = 1; // RT 40 satu-satunya
    $password    = md5(trim($_POST['password']));
    $konfirmasi  = trim($_POST['konfirmasi']);

    if (md5($konfirmasi) !== $password) {
        $error = "Password dan konfirmasi tidak cocok!";
    } else {
        // Cek username sudah ada
        $cek = mysqli_query($conn, "SELECT id_masyarakat FROM masyarakat WHERE username='".mysqli_real_escape_string($conn,$username)."'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan, pilih username lain.";
        } else {
            $sql = "INSERT INTO masyarakat (nama, alamat, nomor_hp, username, password, id_rt) VALUES ('".mysqli_real_escape_string($conn,$nama)."','".mysqli_real_escape_string($conn,$alamat)."','".mysqli_real_escape_string($conn,$nomor_hp)."','".mysqli_real_escape_string($conn,$username)."','$password',$id_rt)";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php?registered=1"); exit;
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
$page_title = "Daftar - SIPEMAS";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card" style="max-width:520px;">
    <div class="auth-logo">
      <div class="nav-logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 12px;">📋</div>
      <h2 style="font-family:'Fraunces',serif;font-size:22px;color:var(--dark);">Buat Akun Baru</h2>
      <p style="font-size:13px;color:var(--gray-500);margin-top:4px;">Daftarkan diri sebagai warga Desa Pekandangan – RT 40</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div class="form-group">
          <label class="form-label">Nama Depan *</label>
          <input type="text" name="nama_depan" class="form-control" placeholder="Contoh: Budi" required value="<?= htmlspecialchars($_POST['nama_depan'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Nama Belakang</label>
          <input type="text" name="nama_belakang" class="form-control" placeholder="Contoh: Santoso" value="<?= htmlspecialchars($_POST['nama_belakang'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" placeholder="Contoh: budi_santoso" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Nomor HP *</label>
        <input type="tel" name="nomor_hp" class="form-control" placeholder="08xxxxxxxxxx" required value="<?= htmlspecialchars($_POST['nomor_hp'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Alamat Lengkap *</label>
        <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Mawar No. 5, RT 40" required value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Wilayah RT</label>
        <input type="text" class="form-control" value="RT 40 – Desa Pekandangan" disabled style="background:var(--gray-100);color:var(--gray-500);">
        <p style="font-size:12px;color:var(--gray-500);margin-top:4px;">Sistem ini khusus untuk warga RT 40 Desa Pekandangan</p>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password *</label>
          <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:20px;">
        <input type="checkbox" id="agree" style="margin-top:3px;accent-color:var(--primary);" required>
        <label for="agree" style="font-size:13px;">Saya menyetujui <a href="#" style="color:var(--primary);">syarat & ketentuan</a> penggunaan SIPEMAS</label>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="justify-content:center;">✅ Daftar Sekarang</button>
    </form>

    <div class="divider"></div>
    <p style="text-align:center;font-size:13px;color:var(--gray-500);">Sudah punya akun? <a href="login.php" style="color:var(--primary);font-weight:600;">Masuk di sini</a></p>
    <p style="text-align:center;margin-top:8px;"><a href="../index.php" style="font-size:13px;color:var(--gray-500);">← Kembali ke Beranda</a></p>
  </div>
</div>
</body>
</html>
