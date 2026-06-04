<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin(); cekRole('rt');

$id_rt   = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];
$no_rt   = $_SESSION['no_rt'];
$inisial = strtoupper(substr($nama, 0, 1));

$total   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_rt=$id_rt"))['c'];
$baru    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_rt=$id_rt AND status='Diterima'"))['c'];
$proses  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_rt=$id_rt AND status='Diproses'"))['c'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_rt=$id_rt AND status='Selesai'"))['c'];

$laporan = mysqli_query($conn,"SELECT l.*, p.judul, p.kategori, m.nama as nama_warga FROM laporan_pengaduan l JOIN pengaduan p ON l.id_pengaduan=p.id_pengaduan JOIN masyarakat m ON l.id_masyarakat=m.id_masyarakat WHERE l.id_rt=$id_rt ORDER BY l.tgl_laporan DESC LIMIT 10");

// Proses tanggapan
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['id_laporan'])) {
    $id_l  = (int)$_POST['id_laporan'];
    $st    = mysqli_real_escape_string($conn, $_POST['status']);
    $tggp  = mysqli_real_escape_string($conn, $_POST['tanggapan']);
    mysqli_query($conn,"UPDATE laporan_pengaduan SET status='$st', tanggapan='$tggp' WHERE id_laporan=$id_l AND id_rt=$id_rt");
    header("Location: dashboard_rt.php?success=1"); exit;
}
$page_title = "Dashboard RT - SIPEMAS";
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
      <div><div class="nav-title">SIPEMAS</div><div class="nav-subtitle">Panel <?= htmlspecialchars($no_rt) ?></div></div>
    </a>
    <ul class="nav-menu">
      <li><a href="dashboard_rt.php" class="active">Dashboard</a></li>
      <li><a href="../pages/forum.php">Forum Diskusi</a></li>
    </ul>
    <div class="nav-actions">
      <div class="dropdown">
        <div class="user-avatar" style="background:#7c3aed;"><?= $inisial ?></div>
        <div class="dropdown-menu">
          <a href="#">🏠 <?= htmlspecialchars($nama) ?></a>
          <a href="../pages/logout.php">🚪 Keluar</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="dashboard-layout">
  <aside class="sidebar">
    <div style="display:flex;align-items:center;gap:12px;padding:12px;background:rgba(255,255,255,0.06);border-radius:10px;margin-bottom:20px;">
      <div style="width:44px;height:44px;background:#7c3aed;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:18px;"><?= $inisial ?></div>
      <div>
        <div style="color:white;font-weight:600;font-size:14px;"><?= htmlspecialchars($nama) ?></div>
        <div style="color:rgba(255,255,255,0.4);font-size:12px;">Ketua <?= htmlspecialchars($no_rt) ?></div>
      </div>
    </div>
    <div class="sidebar-label">Menu RT</div>
    <ul class="sidebar-menu">
      <li><a href="dashboard_rt.php" class="active"><span class="icon">🏠</span> Dashboard</a></li>
      <li><a href="../pages/forum.php"><span class="icon">💬</span> Forum Diskusi</a></li>
      <li><a href="../pages/logout.php"><span class="icon">🚪</span> Keluar</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Tanggapan berhasil disimpan!</div>
    <?php endif; ?>

    <div style="margin-bottom:28px;">
      <h1 style="font-family:'Fraunces',serif;font-size:26px;color:var(--dark);">Dashboard <?= htmlspecialchars($no_rt) ?> 🏠</h1>
      <p style="color:var(--gray-500);">Selamat datang, <?= htmlspecialchars($nama) ?>. Kelola laporan warga di sini.</p>
    </div>

    <div class="stats-row">
      <div class="stat-card"><div class="stat-icon blue">📋</div><div><div class="stat-val"><?=$total?></div><div class="stat-label">Total Laporan</div></div></div>
      <div class="stat-card"><div class="stat-icon yellow">📩</div><div><div class="stat-val"><?=$baru?></div><div class="stat-label">Laporan Baru</div></div></div>
      <div class="stat-card"><div class="stat-icon red">⏳</div><div><div class="stat-val"><?=$proses?></div><div class="stat-label">Diproses</div></div></div>
      <div class="stat-card"><div class="stat-icon green">✅</div><div><div class="stat-val"><?=$selesai?></div><div class="stat-label">Selesai</div></div></div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">📋 Laporan Masuk</span></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php while($l = mysqli_fetch_assoc($laporan)):
            $bc = ['Diproses'=>'yellow','Selesai'=>'green','Diterima'=>'blue','Ditolak'=>'red'][$l['status']] ?? 'gray';
          ?>
          <tr>
            <td><?= htmlspecialchars($l['nama_warga']) ?></td>
            <td style="font-weight:500;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($l['judul']) ?></td>
            <td><span class="badge badge-gray"><?= htmlspecialchars($l['kategori']) ?></span></td>
            <td style="color:var(--gray-500);font-size:13px;"><?= date('d M Y', strtotime($l['tgl_laporan'])) ?></td>
            <td><span class="badge badge-<?=$bc?>"><?= $l['status'] ?></span></td>
            <td><button class="btn btn-sm btn-primary" onclick="buka(<?=$l['id_laporan']?>,<?=$l['id_pengaduan']?>,'<?=htmlspecialchars($l['status'])?>','<?=htmlspecialchars(addslashes($l['tanggapan']??''))?>')">Tanggapi</button></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- Modal Tanggapi -->
<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:16px;padding:32px;width:100%;max-width:500px;margin:24px;">
    <h3 style="font-family:'Fraunces',serif;margin-bottom:16px;">💬 Beri Tanggapan</h3>
    <form method="POST">
      <input type="hidden" name="id_laporan" id="m_id">
      <div class="form-group">
        <label class="form-label">Status Laporan</label>
        <select name="status" id="m_status" class="form-control">
          <option>Diterima</option>
          <option>Diproses</option>
          <option>Selesai</option>
          <option>Ditolak</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Isi Tanggapan</label>
        <textarea name="tanggapan" id="m_tggp" class="form-control" rows="4" placeholder="Tulis tanggapan untuk warga..."></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <button type="button" class="btn btn-outline" onclick="tutup()">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Tanggapan</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
function buka(id,pid,status,tggp){
  document.getElementById('m_id').value=id;
  document.getElementById('m_status').value=status;
  document.getElementById('m_tggp').value=tggp;
  document.getElementById('modal').style.display='flex';
}
function tutup(){ document.getElementById('modal').style.display='none'; }
</script>
</body>
</html>
