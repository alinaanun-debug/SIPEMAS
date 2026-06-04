<?php 
require_once '../config/session.php'; 
require_once '../config/db.php'; 
cekLogin(); cekRole('warga');
?>
<?php $page_title = "Detail Pengaduan - SIPEMAS"; ?>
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
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="pengaduan.php" class="active">Pengaduan Saya</a></li>
      <li><a href="forum.php">Forum</a></li>
    </ul>
    <div class="nav-actions">
      <div class="dropdown">
        <div class="user-avatar">A</div>
        <div class="dropdown-menu">
          <a href="#">👤 Ahmad Fauzi</a>
          <a href="login.php">🚪 Keluar</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="section" style="padding-top:32px;">
  <div class="section-inner">
    <a href="pengaduan.php" style="display:inline-flex;align-items:center;gap:6px;color:var(--gray-500);text-decoration:none;font-size:14px;margin-bottom:20px;">← Kembali ke Daftar Pengaduan</a>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start;">
      <div>
        <div class="card" style="margin-bottom:20px;">
          <div class="card-body">
            <div class="pengaduan-meta" style="margin-bottom:14px;">
              <span class="badge badge-yellow">⏳ Sedang Diproses</span>
              <span class="badge badge-gray">🛣️ Infrastruktur</span>
              <span class="badge badge-gray">RT 02</span>
            </div>
            <h2 style="font-family:'Fraunces',serif;font-size:22px;color:var(--dark);letter-spacing:-0.3px;margin-bottom:12px;">Jalan berlubang di depan Gang Mawar sudah 2 bulan tidak diperbaiki</h2>
            <div style="display:flex;gap:20px;font-size:13px;color:var(--gray-500);margin-bottom:20px;flex-wrap:wrap;">
              <span>📅 Dibuat: 2 hari lalu</span>
              <span>👤 Ahmad Fauzi</span>
              <span>📍 Depan Gang Mawar, RT 02</span>
              <span>🔴 Urgensi: Mendesak</span>
            </div>
            <div class="divider"></div>
            <h4 style="font-weight:600;margin:16px 0 10px;color:var(--dark);">Isi Pengaduan</h4>
            <p style="font-size:15px;line-height:1.8;color:var(--gray-700);">Kondisi jalan di depan Gang Mawar semakin parah dan berbahaya bagi pengendara motor maupun pejalan kaki. Sudah sekitar 2 bulan jalan tersebut berlubang dan belum ada perbaikan.</p>
            <p style="font-size:15px;line-height:1.8;color:var(--gray-700);margin-top:12px;">Terutama saat malam hari, kondisi ini sangat berbahaya karena minim penerangan. Beberapa warga sudah mengalami kecelakaan kecil akibat lubang tersebut. Kami mohon agar segera dilakukan perbaikan.</p>
          </div>
        </div>

        <!-- TANGGAPAN -->
        <div class="card">
          <div class="card-header"><span class="card-title">💬 Riwayat Tanggapan (2)</span></div>
          <div class="card-body" style="padding:0;">
            <div style="padding:20px;border-bottom:1px solid var(--gray-100);background:#f9fafb;">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <div style="width:36px;height:36px;background:#ede9fe;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#7c3aed;">R</div>
                <div>
                  <p style="font-weight:600;font-size:14px;color:var(--dark);">Pak RT 02</p>
                  <p style="font-size:12px;color:var(--gray-500);">1 hari lalu · Ketua RT</p>
                </div>
              </div>
              <p style="font-size:14px;color:var(--gray-700);line-height:1.7;">Terima kasih atas laporannya. Kami sudah meninjau lokasi dan telah mengajukan perbaikan ke pihak desa. Proses perbaikan dijadwalkan minggu depan. Mohon bersabar.</p>
            </div>
            <div style="padding:20px;background:linear-gradient(to right,#eff6ff,transparent);">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <div style="width:36px;height:36px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:var(--primary);">A</div>
                <div>
                  <p style="font-weight:600;font-size:14px;color:var(--dark);">Ahmad Fauzi (Anda)</p>
                  <p style="font-size:12px;color:var(--gray-500);">1 hari lalu · Pelapor</p>
                </div>
              </div>
              <p style="font-size:14px;color:var(--gray-700);line-height:1.7;">Baik, terima kasih Pak RT. Kami tunggu kabar selanjutnya. 🙏</p>
            </div>
          </div>
          <div class="card-body" style="border-top:1px solid var(--gray-100);">
            <h4 style="font-size:14px;font-weight:600;color:var(--dark);margin-bottom:10px;">Tambah Balasan:</h4>
            <textarea class="form-control" rows="3" placeholder="Tulis balasan Anda..."></textarea>
            <div style="display:flex;justify-content:flex-end;margin-top:10px;">
              <button class="btn btn-primary btn-sm">Kirim Balasan</button>
            </div>
          </div>
        </div>
      </div>

      <!-- STATUS TRACKER -->
      <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="card">
          <div class="card-header"><span class="card-title">📊 Status Laporan</span></div>
          <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:0;">
              <?php
              $steps = [
                ['📩 Diterima', 'Laporan masuk ke sistem', '3 Apr 2025', true],
                ['👀 Ditinjau RT', 'RT meninjau laporan Anda', '3 Apr 2025', true],
                ['⏳ Diproses', 'RT sedang menangani masalah', 'Dalam proses', true],
                ['✅ Selesai', 'Masalah terselesaikan', 'Menunggu...', false],
              ];
              foreach($steps as $s):
              ?>
              <div style="display:flex;gap:14px;padding-bottom:20px;position:relative;">
                <div style="display:flex;flex-direction:column;align-items:center;gap:0;">
                  <div style="width:28px;height:28px;border-radius:50%;background:<?= $s[3] ? 'var(--primary)' : 'var(--gray-300)' ?>;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;"><?= $s[3] ? '✓' : '' ?></div>
                  <div style="width:2px;flex:1;background:<?= $s[3] ? 'var(--primary-light)' : 'var(--gray-100)' ?>;min-height:20px;"></div>
                </div>
                <div style="padding-top:2px;">
                  <p style="font-weight:600;font-size:13px;color:<?= $s[3] ? 'var(--dark)' : 'var(--gray-400)' ?>;"><?= $s[0] ?></p>
                  <p style="font-size:12px;color:var(--gray-500);"><?= $s[1] ?></p>
                  <p style="font-size:11px;color:<?= $s[3] ? 'var(--primary)' : 'var(--gray-400)' ?>;margin-top:2px;"><?= $s[2] ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="card" style="background:var(--gray-100);border:none;">
          <div class="card-body">
            <p style="font-size:13px;font-weight:600;color:var(--dark);margin-bottom:8px;">ID Laporan</p>
            <p style="font-size:16px;font-weight:700;color:var(--primary);font-family:monospace;">#PGD-20250403-001</p>
            <div class="divider"></div>
            <p style="font-size:13px;color:var(--gray-500);">Simpan nomor ini untuk memantau status laporan Anda</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
