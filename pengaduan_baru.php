<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin();

$id_user = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];
$role    = $_SESSION['role'];
$inisial = strtoupper(substr($nama, 0, 1));

$sukses = '';
$error  = '';

// FIX: Proses form dengan POST + upload foto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi      = trim($_POST['isi'] ?? '');
    $lokasi   = trim($_POST['lokasi'] ?? '');
    $tujuan_rt= trim($_POST['tujuan_rt'] ?? '');
    $urgensi  = trim($_POST['urgensi'] ?? 'Normal');
    $foto_url = '';

    // Handle upload foto bukti
    if (!empty($_FILES['foto_bukti']['name']) && $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK) {
        $ext     = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        if (!in_array($ext, $allowed)) {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
        } elseif ($_FILES['foto_bukti']['size'] > $maxSize) {
            $error = 'Ukuran file melebihi batas 5MB.';
        } else {
            $uploadDir = '../uploads/pengaduan/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $namafile = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '', basename($_FILES['foto_bukti']['name']));
            $dest = $uploadDir . $namafile;
            if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $dest)) {
                $foto_url = $namafile;
            } else {
                $error = 'Gagal menyimpan file. Coba lagi.';
            }
        }
    }

    if ($error === '' && $judul !== '' && $isi !== '') {
        $j  = mysqli_real_escape_string($conn, $judul);
        $k  = mysqli_real_escape_string($conn, $kategori);
        $i  = mysqli_real_escape_string($conn, $isi);
        $l  = mysqli_real_escape_string($conn, $lokasi);
        $rt = mysqli_real_escape_string($conn, $tujuan_rt);
        $u  = mysqli_real_escape_string($conn, $urgensi);
        $f  = mysqli_real_escape_string($conn, $foto_url);

        $sql = "INSERT INTO pengaduan (id_masyarakat, judul, kategori, isi, lampiran, urgensi)
                VALUES ($id_user, '$j', '$k', '$i', '$f', '$u')";
        if (mysqli_query($conn, $sql)) {
            header("Location: pengaduan.php?sukses=1"); exit;
        } else {
            $error = 'Gagal menyimpan: ' . mysqli_error($conn);
        }
    } elseif ($error === '') {
        $error = 'Judul dan isi pengaduan wajib diisi.';
    }
}

$page_title = "Buat Pengaduan - SIPEMAS";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .upload-area {
      border: 2px dashed var(--gray-300);
      border-radius: 10px;
      padding: 28px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
    }
    .upload-area:hover { border-color: var(--primary); background: #f0f7ff; }
    .upload-area.dragover { border-color: var(--primary); background: #e0f0ff; }
    #previewFoto { display:none; margin-top:12px; }
    #previewFoto img { max-width:180px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
  </style>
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
      <li><a href="pengaduan_baru.php" class="active">Buat Pengaduan</a></li>
      <li><a href="pengaduan.php">Pengaduan Saya</a></li>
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
    <h1>✍️ Buat Pengaduan Baru</h1>
    <p>Sampaikan keluhan atau laporan Anda kepada RT setempat</p>
  </div>
</div>

<div class="section" style="padding-top:40px;">
  <div class="section-inner">
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:28px;align-items:start;">
      <!-- FORM -->
      <div class="card">
        <div class="card-header">
          <span class="card-title">📝 Form Pengaduan</span>
        </div>
        <div class="card-body">
          <div class="alert alert-info">ℹ️ Pengaduan bersifat <strong>pribadi</strong> — hanya dapat dilihat oleh Anda dan RT terkait</div>

          <?php if ($error): ?>
          <div class="alert alert-danger" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:8px;margin-bottom:16px;">⚠️ <?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <!-- FIX: method POST + enctype multipart/form-data agar foto bisa dikirim -->
          <form action="pengaduan_baru.php" method="POST" enctype="multipart/form-data" id="formPengaduan">
            <div class="form-group">
              <label class="form-label">Judul Pengaduan *</label>
              <input type="text" name="judul" class="form-control" placeholder="Contoh: Jalan berlubang di depan Gang Mawar" required value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
              <p style="font-size:12px;color:var(--gray-500);margin-top:5px;">Buat judul yang singkat dan jelas menggambarkan masalah</p>
            </div>

            <div class="form-group">
              <label class="form-label">Kategori Pengaduan *</label>
              <select name="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <option>🛣️ Infrastruktur (Jalan, Jembatan)</option>
                <option>💡 Penerangan Jalan</option>
                <option>🗑️ Kebersihan &amp; Sampah</option>
                <option>💧 Air &amp; Saluran Drainase</option>
                <option>🌳 Lingkungan Hidup</option>
                <option>🏥 Kesehatan &amp; Posyandu</option>
                <option>🔐 Keamanan Lingkungan</option>
                <option>📋 Administrasi &amp; Dokumen</option>
                <option>💬 Lainnya</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Isi Pengaduan *</label>
              <textarea name="isi" class="form-control" rows="6" placeholder="Jelaskan secara rinci masalah yang Anda alami. Sertakan lokasi yang spesifik, waktu kejadian, dan dampak yang ditimbulkan..." required><?= htmlspecialchars($_POST['isi'] ?? '') ?></textarea>
              <p style="font-size:12px;color:var(--gray-500);margin-top:5px;">Semakin detail isi laporan, semakin cepat ditangani</p>
            </div>

            <div class="form-group">
              <label class="form-label">Lokasi Kejadian</label>
              <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Depan rumah no. 15, Gang Mawar RT 02" value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
              <div class="form-group">
                <label class="form-label">Ditujukan ke RT</label>
                <select name="tujuan_rt" class="form-control">
                  <option value="rt40" selected>RT 40 (Wilayah Saya)</option>
                  <option value="rt41">RT 41</option>
                  <option value="rt42">RT 42</option>
                  <option value="rt43">RT 43</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Tingkat Urgensi</label>
                <select name="urgensi" class="form-control">
                  <option value="Normal">🟢 Normal</option>
                  <option value="Mendesak">🟡 Mendesak</option>
                  <option value="Darurat">🔴 Darurat</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Lampiran Bukti (Opsional)</label>
              <!-- FIX: div onclick memicu input file, input punya id & name yang benar -->
              <div class="upload-area" id="uploadArea" onclick="document.getElementById('foto_bukti').click()"
                   ondragover="event.preventDefault();this.classList.add('dragover')"
                   ondragleave="this.classList.remove('dragover')"
                   ondrop="handleDrop(event)">
                <div style="font-size:32px;margin-bottom:8px;">📎</div>
                <p style="font-size:14px;font-weight:600;color:var(--dark);">Klik untuk upload atau drag &amp; drop</p>
                <p style="font-size:12px;color:var(--gray-500);">Format: JPG, PNG, PDF · Maks. 5MB</p>
                <!-- FIX: input file punya id, name, dan accept yang benar -->
                <input type="file" id="foto_bukti" name="foto_bukti" accept="image/jpeg,image/png,.pdf" style="display:none;" onchange="previewFoto(this)">
              </div>
              <!-- Preview foto sebelum kirim -->
              <div id="previewFoto">
                <div style="display:flex;align-items:center;gap:12px;margin-top:10px;padding:10px;background:var(--gray-100);border-radius:8px;">
                  <img id="previewImg" src="" alt="preview">
                  <div>
                    <p id="namaFile" style="font-size:13px;font-weight:600;color:var(--dark);"></p>
                    <p id="ukuranFile" style="font-size:12px;color:var(--gray-500);"></p>
                    <button type="button" onclick="hapusFoto()" style="font-size:12px;color:var(--danger);background:none;border:none;cursor:pointer;padding:0;margin-top:4px;">✕ Hapus</button>
                  </div>
                </div>
              </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
              <a href="dashboard.php" class="btn btn-outline">Batal</a>
              <button type="submit" class="btn btn-primary">📤 Kirim Pengaduan</button>
            </div>
          </form>
        </div>
      </div>

      <!-- SIDEBAR INFO -->
      <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="card">
          <div class="card-header"><span class="card-title">💡 Tips Pengaduan</span></div>
          <div class="card-body" style="padding-top:16px;">
            <div style="display:flex;flex-direction:column;gap:14px;">
              <div style="display:flex;gap:10px;">
                <span style="font-size:20px;flex-shrink:0;">✅</span>
                <div>
                  <p style="font-weight:600;font-size:13px;color:var(--dark);">Buat judul yang jelas</p>
                  <p style="font-size:12px;color:var(--gray-500);">Deskripsikan masalah dengan singkat di judul</p>
                </div>
              </div>
              <div style="display:flex;gap:10px;">
                <span style="font-size:20px;flex-shrink:0;">📍</span>
                <div>
                  <p style="font-weight:600;font-size:13px;color:var(--dark);">Sertakan lokasi spesifik</p>
                  <p style="font-size:12px;color:var(--gray-500);">Sebutkan nama jalan, gang, atau blok</p>
                </div>
              </div>
              <div style="display:flex;gap:10px;">
                <span style="font-size:20px;flex-shrink:0;">📸</span>
                <div>
                  <p style="font-weight:600;font-size:13px;color:var(--dark);">Lampirkan foto bukti</p>
                  <p style="font-size:12px;color:var(--gray-500);">Foto mempercepat verifikasi laporan</p>
                </div>
              </div>
              <div style="display:flex;gap:10px;">
                <span style="font-size:20px;flex-shrink:0;">🕐</span>
                <div>
                  <p style="font-weight:600;font-size:13px;color:var(--dark);">Sebutkan waktu kejadian</p>
                  <p style="font-size:12px;color:var(--gray-500);">Kapan masalah mulai terjadi</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1px solid #bfdbfe;">
          <div class="card-body">
            <h4 style="font-weight:700;color:var(--primary-dark);margin-bottom:8px;">🔒 Kerahasiaan Terjaga</h4>
            <p style="font-size:13px;color:#1e40af;line-height:1.6;">Pengaduan Anda bersifat pribadi dan hanya dapat dilihat oleh Anda dan RT yang bersangkutan.</p>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><span class="card-title">📊 Status Pengaduan</span></div>
          <div class="card-body" style="padding-top:16px;">
            <div style="display:flex;flex-direction:column;gap:10px;">
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                <span class="badge badge-blue">📩 Diterima</span>
                <span style="color:var(--gray-500);">Laporan masuk ke RT</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                <span class="badge badge-yellow">⏳ Diproses</span>
                <span style="color:var(--gray-500);">RT sedang menangani</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                <span class="badge badge-green">✅ Selesai</span>
                <span style="color:var(--gray-500);">Masalah terselesaikan</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px;font-size:13px;">
                <span class="badge badge-red">❌ Ditolak</span>
                <span style="color:var(--gray-500);">Laporan tidak valid</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
function previewFoto(input) {
  var file = input.files[0];
  if (!file) return;
  var area    = document.getElementById('previewFoto');
  var img     = document.getElementById('previewImg');
  var nama    = document.getElementById('namaFile');
  var ukuran  = document.getElementById('ukuranFile');

  nama.textContent   = file.name;
  ukuran.textContent = (file.size / 1024).toFixed(1) + ' KB';
  area.style.display = 'block';

  if (file.type.startsWith('image/')) {
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
  } else {
    img.style.display = 'none';
  }
}

function hapusFoto() {
  document.getElementById('foto_bukti').value = '';
  document.getElementById('previewFoto').style.display = 'none';
  document.getElementById('previewImg').src = '';
}

function handleDrop(event) {
  event.preventDefault();
  document.getElementById('uploadArea').classList.remove('dragover');
  var input = document.getElementById('foto_bukti');
  input.files = event.dataTransfer.files;
  previewFoto(input);
}
</script>
</body>
</html>
