<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin(); cekRole('warga');

$id   = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
$inisial = strtoupper(substr($nama, 0, 1));

// Ambil statistik pengaduan user ini
$total   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM pengaduan WHERE id_masyarakat=$id"))['c'];
$proses  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_masyarakat=$id AND status='Diproses'"))['c'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM laporan_pengaduan WHERE id_masyarakat=$id AND status='Selesai'"))['c'];
$forum   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM forum_pesan WHERE id_pengirim=$id AND role='masyarakat'"))['c'];

// Ambil 3 pengaduan terbaru
$pengaduanTerbaru = mysqli_query($conn,"SELECT p.*, l.status FROM pengaduan p LEFT JOIN laporan_pengaduan l ON p.id_pengaduan=l.id_pengaduan WHERE p.id_masyarakat=$id ORDER BY p.tgl_pengaduan DESC LIMIT 3");

// Ambil 3 forum terbaru
$forumTerbaru = mysqli_query($conn, "SELECT f.*, 
    IFNULL(NULLIF(f.role, ''), 'masyarakat') as role,
    COALESCE(m.nama, r.nama, a.nama) as nama_pengirim
    FROM forum_pesan f
    LEFT JOIN masyarakat m ON f.id_pengirim = m.id_masyarakat AND (f.role = 'masyarakat' OR f.role = '' OR f.role IS NULL)
    LEFT JOIN rt r ON f.id_pengirim = r.id_rt AND f.role = 'rt'
    LEFT JOIN admin a ON f.id_pengirim = a.id_admin AND f.role = 'admin'
    ORDER BY f.waktu_kirim DESC LIMIT 3");

$page_title = "Dashboard - SIPEMAS";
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
      <div><div class="nav-title">SIPEMAS</div><div class="nav-subtitle">Desa Pekandangan · Indramayu</div></div>
    </a>
    <ul class="nav-menu">
      <li><a href="dashboard.php" class="active">Dashboard</a></li>
      <li><a href="pengaduan.php">Pengaduan Saya</a></li>
      <li><a href="forum.php">Forum</a></li>
    </ul>
    <div class="nav-actions">
      <div class="dropdown">
        <div class="user-avatar"><?= $inisial ?></div>
        <div class="dropdown-menu">
          <a href="#">👤 <?= htmlspecialchars($nama) ?></a>
          <a href="#">⚙️ Pengaturan</a>
          <a href="logout.php">🚪 Keluar</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="dashboard-layout">
  <aside class="sidebar">
    <div style="display:flex;align-items:center;gap:12px;padding:12px;background:rgba(255,255,255,0.06);border-radius:10px;margin-bottom:20px;">
      <div style="width:44px;height:44px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:18px;"><?= $inisial ?></div>
      <div>
        <div style="color:white;font-weight:600;font-size:14px;"><?= htmlspecialchars($nama) ?></div>
        <div style="color:rgba(255,255,255,0.4);font-size:12px;">Warga RT 40</div>
      </div>
    </div>
    <div class="sidebar-label">Menu Utama</div>
    <ul class="sidebar-menu">
      <li><a href="dashboard.php" class="active"><span class="icon">🏠</span> Dashboard</a></li>
      <li><a href="pengaduan_baru.php"><span class="icon">✍️</span> Buat Pengaduan</a></li>
      <li><a href="pengaduan.php"><span class="icon">📋</span> Pengaduan Saya</a></li>
      <li><a href="forum.php"><span class="icon">💬</span> Forum Diskusi</a></li>
    </ul>
    <div class="sidebar-label" style="margin-top:20px;">Akun</div>
    <ul class="sidebar-menu">
      <li><a href="logout.php"><span class="icon">🚪</span> Keluar</a></li>
    </ul>
  </aside>

  <main class="dash-content">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:'Fraunces',serif;font-size:26px;color:var(--dark);letter-spacing:-0.5px;">Selamat datang, <?= htmlspecialchars(explode(' ',$nama)[0]) ?>! 👋</h1>
      <p style="color:var(--gray-500);margin-top:4px;">Pantau dan kelola pengaduan Anda di sini</p>
    </div>

    <div class="stats-row">
      <div class="stat-card"><div class="stat-icon blue">📋</div><div><div class="stat-val"><?= $total ?></div><div class="stat-label">Total Pengaduan</div></div></div>
      <div class="stat-card"><div class="stat-icon yellow">⏳</div><div><div class="stat-val"><?= $proses ?></div><div class="stat-label">Sedang Diproses</div></div></div>
      <div class="stat-card"><div class="stat-icon green">✅</div><div><div class="stat-val"><?= $selesai ?></div><div class="stat-label">Selesai</div></div></div>
      <div class="stat-card"><div class="stat-icon red">💬</div><div><div class="stat-val"><?= $forum ?></div><div class="stat-label">Pesan Forum</div></div></div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;flex-wrap:wrap;">
      <div class="card">
        <div class="card-header">
          <span class="card-title">📋 Pengaduan Terbaru Saya</span>
          <a href="pengaduan_baru.php" class="btn btn-primary btn-sm">+ Buat Baru</a>
        </div>
        <div class="card-body" style="padding:0;">
          <?php if (mysqli_num_rows($pengaduanTerbaru) === 0): ?>
          <div style="padding:24px;text-align:center;color:var(--gray-500);font-size:14px;">Belum ada pengaduan. <a href="pengaduan_baru.php" style="color:var(--primary);">Buat sekarang</a></div>
          <?php else: while($p = mysqli_fetch_assoc($pengaduanTerbaru)):
            $st = $p['status'] ?? 'Diterima';
            $bc = ['Diproses'=>'yellow','Selesai'=>'green','Diterima'=>'blue','Ditolak'=>'red'][$st] ?? 'gray';
          ?>
          <div style="padding:14px 20px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:12px;">
            <span class="badge badge-<?= $bc ?>"><?= $st ?></span>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:14px;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($p['judul']) ?></div>
              <div style="font-size:12px;color:var(--gray-500);"><?= date('d M Y', strtotime($p['tgl_pengaduan'])) ?></div>
            </div>
            <a href="detail_pengaduan.php?id=<?= $p['id_pengaduan'] ?>" class="btn btn-sm btn-outline">Detail</a>
          </div>
          <?php endwhile; endif; ?>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <span class="card-title">💬 Forum Terbaru</span>
          <a href="forum.php" class="btn btn-outline btn-sm">Buka Forum</a>
        </div>
        <div class="card-body" style="padding:0;">
          <?php if (mysqli_num_rows($forumTerbaru) === 0): ?>
          <div style="padding:24px;text-align:center;color:var(--gray-500);font-size:14px;">Belum ada pesan di forum.</div>
          <?php else: while($f = mysqli_fetch_assoc($forumTerbaru)):

        $role = $f['role'] ?? 'masyarakat'; // 

        if ($role == 'warga' || $role == '') {
        $role = 'masyarakat';
}

        $ini = strtoupper(substr($f['nama_pengirim'] ?? '?', 0, 1));
        $bg = ['masyarakat'=>'#dbeafe', 'rt'=>'#ede9fe', 'admin'=>'#fee2e2'][$role] ?? '#dbeafe';
        $fc = ['masyarakat'=>'var(--primary)', 'rt'=>'#7c3aed', 'admin'=>'#e02424'][$role] ?? 'var(--primary)';
          ?>
          <div style="padding:12px 20px;border-bottom:1px solid var(--gray-100);">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px;">
              <div style="width:28px;height:28px;background:<?=$bg?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:<?=$fc?>;"><?=$ini?></div>
              <span style="font-size:13px;font-weight:600;color:var(--dark);"><?= htmlspecialchars($f['nama_pengirim'] ?? '-') ?></span>
              <span style="font-size:11px;color:var(--gray-500);">· <?= date('d M', strtotime($f['waktu_kirim'])) ?></span>
            </div>
            <p style="font-size:13px;color:var(--gray-700);margin-left:36px;"><?= htmlspecialchars(mb_substr($f['isi_pesan'],0,80)) . (mb_strlen($f['isi_pesan'])>80?'...':'') ?></p>
          </div>
          <?php endwhile; endif; ?>
        </div>
      </div>
    </div>

    <div style="margin-top:24px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:var(--radius);padding:24px;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;">
      <div>
        <h3 style="font-weight:700;color:var(--primary-dark);margin-bottom:6px;">Ada masalah di lingkungan Anda?</h3>
        <p style="font-size:14px;color:#1e40af;">Sampaikan sekarang dan RT 40 akan segera menanggapi pengaduan Anda</p>
      </div>
      <a href="pengaduan_baru.php" class="btn btn-primary btn-lg">✍️ Buat Pengaduan</a>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
