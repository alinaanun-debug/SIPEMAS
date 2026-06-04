<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin(); cekRole('admin');

$nama    = $_SESSION['nama'];
$inisial = strtoupper(substr($nama, 0, 1));

// Hapus user jika diminta
if (isset($_GET['hapus_user'])) {
    $hid = (int)$_GET['hapus_user'];
    mysqli_query($conn,"DELETE FROM masyarakat WHERE id_masyarakat=$hid");
    header("Location: dashboard_admin.php?msg=hapus"); exit;
}

$total_warga  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM masyarakat"))['c'];
$total_laporan= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan"))['c'];
$pending      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE status='Diterima'"))['c'];
$selesai      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE status='Selesai'"))['c'];

$warga = mysqli_query($conn,"SELECT m.*, r.no_rt FROM masyarakat m LEFT JOIN rt r ON m.id_rt=r.id_rt ORDER BY m.created_at DESC");
$semua_laporan = mysqli_query($conn,"SELECT l.*, p.judul, p.kategori, m.nama as nama_warga, r.no_rt FROM laporan_pengaduan l JOIN pengaduan p ON l.id_pengaduan=p.id_pengaduan JOIN masyarakat m ON l.id_masyarakat=m.id_masyarakat JOIN rt r ON l.id_rt=r.id_rt ORDER BY l.tgl_laporan DESC LIMIT 15");

$page_title = "Dashboard Admin - SIPEMAS";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="nav-brand">
      <div class="nav-logo-icon">📋</div>
      <div><div class="nav-title">SIPEMAS</div><div class="nav-subtitle">Panel Admin</div></div>
    </a>
    <ul class="nav-menu">
      <li><a href="dashboard_admin.php" class="active">Dashboard</a></li>
      <li><a href="../pages/forum.php">Monitor Forum</a></li>
    </ul>
    <div class="nav-actions">
      <div class="dropdown">
        <div class="user-avatar" style="background:#e02424;"><?= $inisial ?></div>
        <div class="dropdown-menu">
          <a href="#">⚙️ <?= htmlspecialchars($nama) ?></a>
          <a href="../pages/logout.php">🚪 Keluar</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="dashboard-layout">
  <aside class="sidebar">
    <div style="padding:12px;background:rgba(255,255,255,0.06);border-radius:10px;margin-bottom:20px;text-align:center;">
      <div style="width:44px;height:44px;background:#e02424;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:18px;margin:0 auto 8px;"><?=$inisial?></div>
      <div style="color:white;font-weight:600;font-size:14px;"><?= htmlspecialchars($nama) ?></div>
      <div style="color:rgba(255,255,255,0.4);font-size:12px;">Super Admin</div>
    </div>
    <div class="sidebar-label">Manajemen</div>
    <ul class="sidebar-menu">
      <li><a href="dashboard_admin.php" class="active"><span class="icon">🏠</span> Dashboard</a></li>
      <li><a href="#tab-warga" onclick="showTab('warga')"><span class="icon">👥</span> Kelola Warga</a></li>
      <li><a href="#tab-laporan" onclick="showTab('laporan')"><span class="icon">📋</span> Semua Laporan</a></li>
      <li><a href="../pages/forum.php"><span class="icon">💬</span> Monitor Forum</a></li>
      <li><a href="../pages/logout.php"><span class="icon">🚪</span> Keluar</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <?php if(isset($_GET['msg'])&&$_GET['msg']==='hapus'): ?>
    <div class="alert alert-success">✅ Data pengguna berhasil dihapus.</div>
    <?php endif; ?>

    <div style="margin-bottom:28px;">
      <h1 style="font-family:'Fraunces',serif;font-size:26px;color:var(--dark);">Panel Administrator ⚙️</h1>
      <p style="color:var(--gray-500);">Selamat datang, <?= htmlspecialchars($nama) ?>. Kelola seluruh sistem SIPEMAS.</p>
    </div>

    <div class="stats-row">
      <div class="stat-card"><div class="stat-icon blue">👥</div><div><div class="stat-val"><?=$total_warga?></div><div class="stat-label">Total Warga Terdaftar</div></div></div>
      <div class="stat-card"><div class="stat-icon green">🏠</div><div><div class="stat-val">1</div><div class="stat-label">RT Aktif (RT 40)</div></div></div>
      <div class="stat-card"><div class="stat-icon yellow">📋</div><div><div class="stat-val"><?=$total_laporan?></div><div class="stat-label">Total Laporan</div></div></div>
      <div class="stat-card"><div class="stat-icon red">⚠️</div><div><div class="stat-val"><?=$pending?></div><div class="stat-label">Belum Ditangani</div></div></div>
    </div>

    <!-- TAB MENU -->
    <div style="display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid var(--gray-100);padding-bottom:0;">
      <button id="btn-warga" onclick="showTab('warga')" class="btn btn-sm" style="border-radius:8px 8px 0 0;border-bottom:3px solid var(--primary);background:var(--primary-light);color:var(--primary);">👥 Kelola Warga</button>
      <button id="btn-laporan" onclick="showTab('laporan')" class="btn btn-sm" style="border-radius:8px 8px 0 0;background:transparent;color:var(--gray-500);">📋 Semua Laporan</button>
    </div>

    <!-- TAB WARGA -->
    <div id="tab-warga">
      <div class="card">
        <div class="card-header"><span class="card-title">👥 Data Warga Terdaftar</span><span style="font-size:13px;color:var(--gray-500);">Total: <?=$total_warga?> warga</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Nama Lengkap</th><th>Username</th><th>No. HP</th><th>Alamat</th><th>RT</th><th>Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no=1; while($w = mysqli_fetch_assoc($warga)): ?>
            <tr>
              <td style="color:var(--gray-500);"><?=$no++?></td>
              <td style="font-weight:600;"><?= htmlspecialchars($w['nama']) ?></td>
              <td style="font-family:monospace;color:var(--primary);"><?= htmlspecialchars($w['username']) ?></td>
              <td><?= htmlspecialchars($w['nomor_hp']) ?></td>
              <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;"><?= htmlspecialchars($w['alamat']) ?></td>
              <td><span class="badge badge-blue"><?= htmlspecialchars($w['no_rt'] ?? '-') ?></span></td>
              <td style="font-size:12px;color:var(--gray-500);"><?= date('d M Y', strtotime($w['created_at'])) ?></td>
              <td>
                <a href="dashboard_admin.php?hapus_user=<?=$w['id_masyarakat']?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus warga <?= htmlspecialchars($w['nama']) ?>?')">🗑️ Hapus</a>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TAB LAPORAN -->
    <div id="tab-laporan" style="display:none;">
      <div class="card">
        <div class="card-header"><span class="card-title">📋 Semua Laporan Pengaduan</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Pelapor</th><th>RT</th><th>Judul Laporan</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while($l = mysqli_fetch_assoc($semua_laporan)):
              $bc = ['Diproses'=>'yellow','Selesai'=>'green','Diterima'=>'blue','Ditolak'=>'red'][$l['status']] ?? 'gray';
            ?>
            <tr>
              <td style="font-weight:500;"><?= htmlspecialchars($l['nama_warga']) ?></td>
              <td><span class="badge badge-blue"><?= htmlspecialchars($l['no_rt']) ?></span></td>
              <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($l['judul']) ?></td>
              <td style="font-size:13px;"><?= htmlspecialchars($l['kategori']) ?></td>
              <td style="font-size:13px;color:var(--gray-500);"><?= date('d M Y', strtotime($l['tgl_laporan'])) ?></td>
              <td><span class="badge badge-<?=$bc?>"><?= $l['status'] ?></span></td>
              <td>
                <a href="hapus_laporan.php?id=<?=$l['id_laporan']?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus laporan ini?')">🗑️</a>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
<script>
function showTab(tab) {
  document.getElementById('tab-warga').style.display   = tab==='warga'  ?'block':'none';
  document.getElementById('tab-laporan').style.display = tab==='laporan'?'block':'none';
  document.getElementById('btn-warga').style.cssText   = tab==='warga'  ?'border-radius:8px 8px 0 0;border-bottom:3px solid var(--primary);background:var(--primary-light);color:var(--primary);font-size:13px;padding:8px 16px;':'border-radius:8px 8px 0 0;background:transparent;color:var(--gray-500);font-size:13px;padding:8px 16px;border:none;cursor:pointer;';
  document.getElementById('btn-laporan').style.cssText = tab==='laporan'?'border-radius:8px 8px 0 0;border-bottom:3px solid var(--primary);background:var(--primary-light);color:var(--primary);font-size:13px;padding:8px 16px;':'border-radius:8px 8px 0 0;background:transparent;color:var(--gray-500);font-size:13px;padding:8px 16px;border:none;cursor:pointer;';
}
</script>
</body>
</html>
