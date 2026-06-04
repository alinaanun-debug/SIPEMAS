<?php
require_once '../config/session.php';
require_once '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));
    $role     = $_POST['role'];

    if ($role === 'warga') {
        $sql = "SELECT * FROM masyarakat WHERE username='".mysqli_real_escape_string($conn,$username)."' AND password='$password'";
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            $_SESSION['user_id']  = $row['id_masyarakat'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = 'warga';
            $_SESSION['id_rt']    = $row['id_rt'];
            header("Location: dashboard.php"); exit;
        } else { $error = "Username atau password salah!"; }

    } elseif ($role === 'rt') {
        $sql = "SELECT * FROM rt WHERE username='".mysqli_real_escape_string($conn,$username)."' AND password='$password'";
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            $_SESSION['user_id']  = $row['id_rt'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = 'rt';
            $_SESSION['no_rt']    = $row['no_rt'];
            header("Location: ../rt/dashboard_rt.php"); exit;
        } else { $error = "Username atau password RT salah!"; }

    } elseif ($role === 'admin') {
        $sql = "SELECT * FROM admin WHERE username='".mysqli_real_escape_string($conn,$username)."' AND password='$password'";
        $res = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($res)) {
            $_SESSION['user_id']  = $row['id_admin'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = 'admin';
            header("Location: ../admin/dashboard_admin.php"); exit;
        } else { $error = "Username atau password Admin salah!"; }
    }
}
$page_title = "Masuk - SIPEMAS";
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
  <div class="auth-card" style="max-width:460px;">
    <div class="auth-logo">
      <div class="nav-logo-icon" style="width:56px;height:56px;font-size:26px;margin:0 auto 12px;">📋</div>
      <h2 style="font-family:'Fraunces',serif;font-size:22px;color:var(--dark);">Selamat Datang</h2>
      <p style="font-size:13px;color:var(--gray-500);margin-top:4px;">Masuk ke SIPEMAS Desa Pekandangan</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['registered'])): ?>
    <div class="alert alert-success">✅ Akun berhasil dibuat! Silakan login.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error']==='akses_ditolak'): ?>
    <div class="alert alert-danger">❌ Akses ditolak. Login sesuai peran Anda.</div>
    <?php endif; ?>

    <div class="form-tabs">
      <button class="form-tab active" onclick="switchRole(this,'warga')" type="button">👤 Warga</button>
      <button class="form-tab" onclick="switchRole(this,'rt')" type="button">🏠 RT</button>
      <button class="form-tab" onclick="switchRole(this,'admin')" type="button">⚙️ Admin</button>
    </div>

    <div id="info-warga" class="alert alert-info" style="font-size:13px;margin-bottom:16px;">👤 <strong>Login Warga</strong> — untuk masyarakat Desa Pekandangan</div>
    <div id="info-rt"    class="alert alert-warning" style="font-size:13px;margin-bottom:16px;display:none;">🏠 <strong>Login RT</strong> — khusus Ketua RT yang menangani laporan warga</div>
    <div id="info-admin" class="alert" style="font-size:13px;margin-bottom:16px;display:none;background:#fdf4ff;border-color:#a855f7;color:#7e22ce;">⚙️ <strong>Login Admin</strong> — akses penuh ke seluruh sistem</div>

    <form method="POST">
      <input type="hidden" name="role" id="roleInput" value="warga">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
          <input type="checkbox" style="accent-color:var(--primary);"> Ingat saya
        </label>
        <a href="#" style="font-size:13px;color:var(--primary);text-decoration:none;">Lupa password?</a>
      </div>
      <button type="submit" class="btn btn-primary btn-full" id="btnLogin" style="justify-content:center;">Masuk sebagai Warga</button>
    </form>

    <div class="divider"></div>
    <p style="text-align:center;font-size:13px;color:var(--gray-500);">Belum punya akun? <a href="register.php" style="color:var(--primary);font-weight:600;">Daftar sekarang</a></p>
    <p style="text-align:center;margin-top:8px;"><a href="../index.php" style="font-size:13px;color:var(--gray-500);">← Kembali ke Beranda</a></p>

    <div style="margin-top:20px;background:var(--gray-100);border-radius:10px;padding:14px;">
      <p style="font-size:11px;font-weight:700;letter-spacing:1px;color:var(--gray-500);text-transform:uppercase;margin-bottom:10px;">Akun Demo</p>
      <div style="display:grid;gap:6px;font-size:12px;">
        <div style="display:flex;justify-content:space-between;padding:6px 10px;background:white;border-radius:6px;"><span>👤 Warga</span><span style="font-family:monospace;color:var(--primary);">warga1 / warga123</span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 10px;background:white;border-radius:6px;"><span>🏠 RT 40</span><span style="font-family:monospace;color:var(--primary);">rt40 / rt40pass</span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 10px;background:white;border-radius:6px;"><span>⚙️ Admin</span><span style="font-family:monospace;color:var(--primary);">admin / admin123</span></div>
      </div>
    </div>
  </div>
</div>
<script>
function switchRole(btn, role) {
  document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('roleInput').value = role;
  document.getElementById('info-warga').style.display = role==='warga'?'flex':'none';
  document.getElementById('info-rt').style.display    = role==='rt'?'flex':'none';
  document.getElementById('info-admin').style.display = role==='admin'?'flex':'none';
  const l={warga:'Warga',rt:'RT',admin:'Admin'};
  document.getElementById('btnLogin').textContent = 'Masuk sebagai '+l[role];
}
</script>
</body>
</html>
