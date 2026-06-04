<?php 
require_once '../config/session.php'; 
require_once '../config/db.php'; 
cekLogin(); 
cekRole('warga'); 
// Ambil data nama asli dari akun yang login (bukan nulis manual lagi)
$id_user = $_SESSION['user_id'] ?? '';
$nama    = $_SESSION['nama'] ?? 'Warga'; 
$inisial = strtoupper(substr($nama, 0, 1));
?>

$page_title = "Pengaduan Saya - SIPEMAS"; 

// Query untuk mengambil data pengaduan asli dari database milik user yang login
$query_pengaduan = mysqli_query($conn, "SELECT p.*, l.status 
    FROM pengaduan p 
    LEFT JOIN laporan_pengaduan l ON p.id_pengaduan = l.id_pengaduan 
    WHERE p.id_masyarakat = '$id_user' 
    ORDER BY p.tgl_pengaduan DESC");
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
<nav class="navbar">
  <div class="navbar-inner">
    <a href="../index.php" class="nav-brand">
      <div class="nav-logo-icon">📋</div>
      <div><div class="nav-title">SIPEMAS</div><div class="nav-subtitle">Desa Pekandangan · Indramayu</div></div>
    </a>
    <ul class="nav-menu">
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="pengaduan_baru.php">Buat Pengaduan</a></li>
      <li><a href="pengaduan.php" class="active">Pengaduan Saya</a></li>
      <li><a href="forum.php">Forum</a></li>
    </ul>
  <div class="nav-actions">
  <div class="dropdown">
    <div class="user-avatar"><?= $inisial ?></div>
    <div class="dropdown-menu">
      <a href="#">👤 <?= htmlspecialchars($nama) ?></a>
      <a href="logout.php">🚪 Keluar</a>
    </div>
  </div>
</div>
  </div>
</nav>

<div class="page-header">
  <div class="page-header-inner">
    <h1>📋 Pengaduan Saya</h1>
    <p>Daftar semua laporan pengaduan yang telah Anda buat</p>
  </div>
</div>

<div class="section" style="padding-top:36px;">
  <div class="section-inner">
    <!-- FILTER BAR -->
    <div class="card" style="margin-bottom:24px;">
      <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
        <input type="text" class="form-control" placeholder="🔍 Cari pengaduan..." style="max-width:280px;">
        <select class="form-control" style="max-width:180px;">
          <option>Semua Status</option>
          <option>Diterima</option>
          <option>Diproses</option>
          <option>Selesai</option>
          <option>Ditolak</option>
        </select>
        <select class="form-control" style="max-width:150px;">
          <option>Semua RT</option>
          <option>RT 40</option>
        </select>
        <a href="pengaduan_baru.php" class="btn btn-primary" style="margin-left:auto;">+ Buat Pengaduan Baru</a>
      </div>
    </div>

    <!-- LIST -->
    <?php
    $data = [
      ['Jalan berlubang di depan Gang Mawar', 'Kondisi jalan semakin parah dan berbahaya bagi pengendara motor, terutama saat malam hari karena minim penerangan. Sudah 2 bulan tidak ada perbaikan.', 'Diproses', 'yellow', '2 hari lalu', 'RT 02', '🛣️ Infrastruktur', 'Ahmad Fauzi', 2],
      ['Lampu jalan padam di Blok A sudah seminggu', 'Lampu penerangan jalan di Blok A tidak menyala sudah lebih dari seminggu. Warga kesulitan beraktivitas malam hari dan rawan tindak kejahatan.', 'Selesai', 'green', '5 hari lalu', 'RT 02', '💡 Penerangan', 'Ahmad Fauzi', 0],
      ['Sampah menumpuk di depan saluran air', 'Tumpukan sampah di depan saluran air sudah menumpuk 3 hari dan mulai menimbulkan bau yang menyengat di sekitar area pemukiman.', 'Diterima', 'blue', '1 hari lalu', 'RT 02', '🗑️ Kebersihan', 'Ahmad Fauzi', 1],
      ['Drainase mampet menyebabkan genangan air', 'Setelah hujan deras, air selalu menggenang di depan gang selama beberapa jam. Menyebabkan akses jalan sulit dilalui.', 'Diproses', 'yellow', '8 hari lalu', 'RT 02', '💧 Drainase', 'Ahmad Fauzi', 3],
      ['Tiang listrik miring dan membahayakan', 'Ada tiang listrik yang miring ke jalan akibat tertabrak kendaraan beberapa hari lalu. Berpotensi roboh dan berbahaya untuk warga.', 'Selesai', 'green', '14 hari lalu', 'RT 02', '⚡ Lainnya', 'Ahmad Fauzi', 0],
    ];
    foreach($data as $i => $p):
    ?>
    <div class="pengaduan-card">
      <div class="pengaduan-meta">
        <span class="badge badge-<?= $p[3] ?>"><?php if($p[2]=='Diproses') echo '⏳'; elseif($p[2]=='Selesai') echo '✅'; elseif($p[2]=='Diterima') echo '📩'; else echo '❌'; ?> <?= $p[2] ?></span>
        <span class="badge badge-gray"><?= $p[6] ?></span>
        <span class="badge badge-gray"><?= $p[5] ?></span>
        <?php if($p[8] > 0): ?>
        <span class="badge badge-blue">💬 <?= $p[8] ?> Tanggapan</span>
        <?php endif; ?>
      </div>
      <div class="pengaduan-title"><?= $p[0] ?></div>
      <div class="pengaduan-excerpt"><?= $p[1] ?></div>
      <div class="pengaduan-footer">
        <span>📅 <?= $p[4] ?></span>
        <div style="display:flex;gap:8px;">
          <a href="detail_pengaduan.php" class="btn btn-sm btn-outline">📄 Lihat Detail</a>
          <?php if($p[2] !== 'Selesai'): ?>
          <a href="#" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-700);">✏️ Edit</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
