<?php
$page_title = "SIPEMAS - Sistem Pengaduan Masyarakat";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-layout">
      <div>
        <div class="hero-badge">
          <span></span>
          Sistem Aktif · Desa Pekandangan
        </div>
        <h1>Sampaikan <em>Pengaduan</em> Anda Secara Online</h1>
        <p>Platform pengaduan masyarakat berbasis web yang menghubungkan warga Desa Pekandangan dengan RT secara cepat, transparan, dan mudah diakses.</p>
        <div style="display:flex;gap:14px;flex-wrap:wrap;">
          <a href="pages/register.php" class="btn btn-white btn-lg">🚀 Mulai Mengadu</a>
          <a href="pages/tentang.php" class="btn btn-lg" style="background:rgba(255,255,255,0.12);color:white;border:2px solid rgba(255,255,255,0.25);">Pelajari Lebih Lanjut</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="num">5</div>
            <div class="label">Total Pengaduan</div>
          </div>
          <div class="hero-stat">
            <div class="num">89%</div>
            <div class="label">Terselesaikan</div>
          </div>
          <div class="hero-stat">
            <div class="num">1</div>
            <div class="label">Wilayah RT Aktif</div>
          </div>
        </div>
      </div>

      <div class="hero-form-card animate-in">
        <h3 style="font-family:'Fraunces',serif;font-size:20px;color:var(--dark);margin-bottom:6px;">Buat Pengaduan Cepat</h3>
        <p style="font-size:13px;color:var(--gray-500);margin-bottom:20px;">Sudah punya akun? Langsung kirim laporan Anda</p>
        
        <div class="form-tabs">
          <button class="form-tab active" onclick="switchTab(this,'login')">Masuk & Adukan</button>
          <button class="form-tab" onclick="switchTab(this,'register')">Daftar Baru</button>
        </div>

        <div id="login-form">
          <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" placeholder="Masukkan username Anda">
          </div>
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="••••••••">
          </div>
          <a href="pages/login.php" class="btn btn-primary btn-full" style="justify-content:center;">Masuk ke Sistem</a>
          <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--gray-500);">Lupa password? <a href="#" style="color:var(--primary);">Reset di sini</a></p>
        </div>

        <div id="register-form" style="display:none;">
          <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" placeholder="Nama lengkap Anda">
          </div>
          <div class="form-group">
            <label class="form-label">Nomor HP</label>
            <input type="text" class="form-control" placeholder="08xxxxxxxxxx">
          </div>
          <a href="pages/register.php" class="btn btn-primary btn-full" style="justify-content:center;">Daftar Sekarang</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" style="background:white;">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Cara Kerja</div>
      <h2>Mudah, Cepat, Transparan</h2>
      <p>Proses pengaduan yang sederhana untuk memastikan keluhan Anda ditangani dengan baik</p>
    </div>
    <div class="steps-grid">
      <div class="step-item animate-in">
        <div class="step-num">1</div>
        <h4>Daftar & Masuk</h4>
        <p>Buat akun menggunakan data diri Anda sebagai warga Desa Pekandangan</p>
      </div>
      <div class="step-item animate-in">
        <div class="step-num">2</div>
        <h4>Tulis Pengaduan</h4>
        <p>Sampaikan keluhan atau laporan Anda dengan jelas dan lengkap</p>
      </div>
      <div class="step-item animate-in">
        <div class="step-num">3</div>
        <h4>Diterima RT</h4>
        <p>RT menerima notifikasi dan segera meninjau laporan yang masuk</p>
      </div>
      <div class="step-item animate-in">
        <div class="step-num">4</div>
        <h4>Tanggapan Diberikan</h4>
        <p>RT memberikan tanggapan dan tindak lanjut atas laporan Anda</p>
      </div>
      <div class="step-item animate-in">
        <div class="step-num">5</div>
        <h4>Masalah Selesai</h4>
        <p>Laporan Anda diproses hingga masalah terselesaikan dengan tuntas</p>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section" style="background:#f7f8fc;">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-tag">Fitur Unggulan</div>
      <h2>Semua yang Anda Butuhkan</h2>
      <p>SIPEMAS hadir dengan fitur-fitur lengkap untuk kemudahan pengaduan masyarakat</p>
    </div>
    <div class="features-grid">
      <div class="feature-card animate-in">
        <div class="feature-icon blue">🔒</div>
        <h3>Pengaduan Pribadi</h3>
        <p>Laporan Anda bersifat rahasia dan hanya dapat dilihat oleh Anda dan RT terkait. Privasi Anda terjaga sepenuhnya.</p>
      </div>
      <div class="feature-card animate-in">
        <div class="feature-icon green">💬</div>
        <h3>Forum Diskusi Publik</h3>
        <p>Berdiskusi terbuka dengan warga dan RT lainnya seperti grup WhatsApp untuk membahas isu lingkungan bersama.</p>
      </div>
      <div class="feature-card animate-in">
        <div class="feature-icon orange">📊</div>
        <h3>Lacak Status Laporan</h3>
        <p>Pantau perkembangan laporan Anda secara real-time mulai dari diterima hingga diselesaikan oleh RT.</p>
      </div>
      <div class="feature-card animate-in">
        <div class="feature-icon purple">🔔</div>
        <h3>Notifikasi Tanggapan</h3>
        <p>Dapatkan pemberitahuan langsung ketika RT memberikan tanggapan atas pengaduan yang Anda sampaikan.</p>
      </div>
      <div class="feature-card animate-in">
        <div class="feature-icon blue">📱</div>
        <h3>Akses di Mana Saja</h3>
        <p>Dapat diakses dari smartphone, tablet, atau komputer kapan saja dan di mana saja selama terhubung internet.</p>
      </div>
      <div class="feature-card animate-in">
        <div class="feature-icon green">🛡️</div>
        <h3>Aman & Terpercaya</h3>
        <p>Sistem keamanan login yang ketat memastikan hanya warga terdaftar yang dapat mengakses dan mengirim laporan.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#1a56db,#1e429f);padding:72px 24px;">
  <div style="max-width:700px;margin:0 auto;text-align:center;">
    <h2 style="font-family:'Fraunces',serif;font-size:36px;color:white;margin-bottom:16px;letter-spacing:-0.5px;">Suara Anda <em style="font-style:italic;color:#93c5fd;">Penting</em> bagi Desa</h2>
    <p style="color:rgba(255,255,255,0.75);font-size:16px;margin-bottom:32px;line-height:1.7;">Jangan biarkan masalah di lingkungan Anda terabaikan. Bersama SIPEMAS, mari wujudkan Desa Pekandangan yang lebih baik.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="pages/register.php" class="btn btn-white btn-lg">✍️ Daftar Gratis Sekarang</a>
      <a href="pages/pengaduan.php" class="btn btn-lg" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.3);">📋 Lihat Contoh Pengaduan</a>
    </div>
  </div>
</section>

<!-- PENGADUAN TERBARU -->
<section class="section">
  <div class="section-inner">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;">
      <div>
        <div class="section-tag" style="margin-bottom:8px;">Publik</div>
        <h2 style="font-family:'Fraunces',serif;font-size:26px;color:var(--dark);letter-spacing:-0.5px;">Pengaduan Terbaru</h2>
      </div>
      <a href="pages/pengaduan.php" class="btn btn-outline btn-sm">Lihat Semua →</a>
    </div>

    <div class="pengaduan-card">
      <div class="pengaduan-meta">
        <span class="badge badge-yellow">⏳ Diproses</span>
        <span class="badge badge-gray">RT 40</span>
      </div>
      <div class="pengaduan-title">Jalan berlubang di depan Gang Mawar sudah 2 bulan tidak diperbaiki</div>
      <div class="pengaduan-excerpt">Kondisi jalan semakin parah dan berbahaya bagi pengendara motor, terutama saat malam hari karena minim penerangan...</div>
      <div class="pengaduan-footer">
        <span>👤 Ahmad Fauzi · RT 40</span>
        <span>📅 2 hari lalu</span>
        <a href="pages/login.php" class="btn btn-sm btn-outline">Lihat Detail</a>
      </div>
    </div>

    <div class="pengaduan-card">
      <div class="pengaduan-meta">
        <span class="badge badge-green">✅ Selesai</span>
        <span class="badge badge-gray">RT 40</span>
      </div>
      <div class="pengaduan-title">Lampu jalan padam di Blok B sudah seminggu</div>
      <div class="pengaduan-excerpt">Lampu penerangan jalan di Blok B tidak menyala sudah lebih dari seminggu. Warga kesulitan beraktivitas malam hari dan rawan kejahatan...</div>
      <div class="pengaduan-footer">
        <span>👤 Siti Rahayu · RT 40</span>
        <span>📅 5 hari lalu</span>
        <a href="pages/login.php" class="btn btn-sm btn-outline">Lihat Detail</a>
      </div>
    </div>

    <div class="pengaduan-card">
      <div class="pengaduan-meta">
        <span class="badge badge-blue">📩 Diterima</span>
        <span class="badge badge-gray">RT 40</span>
      </div>
      <div class="pengaduan-title">Sampah menumpuk di depan saluran air tidak diangkut</div>
      <div class="pengaduan-excerpt">Tumpukan sampah di depan saluran air RW 02 sudah menumpuk selama 3 hari dan mulai menimbulkan bau yang menyengat di sekitar area...</div>
      <div class="pengaduan-footer">
        <span>👤 Budi Santoso · RT 40</span>
        <span>📅 1 hari lalu</span>
        <a href="pages/login.php" class="btn btn-sm btn-outline">Lihat Detail</a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function switchTab(btn, tab) {
  document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('login-form').style.display = tab === 'login' ? 'block' : 'none';
  document.getElementById('register-form').style.display = tab === 'register' ? 'block' : 'none';
}
</script>
</body>
</html>
