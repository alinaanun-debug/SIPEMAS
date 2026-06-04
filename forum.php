<?php
require_once '../config/session.php';
require_once '../config/db.php';
cekLogin();

$id_user = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];
$role    = $_SESSION['role'];
$inisial = strtoupper(substr($nama, 0, 1));

// Kirim pesan (teks atau file)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi = trim($_POST['isi_pesan'] ?? '');
    $file_url = '';

    // Handle upload file/foto/video
    if (!empty($_FILES['media']['name']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $ext     = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','mp4','mov','avi','webm','pdf'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        if (in_array($ext, $allowed) && $_FILES['media']['size'] <= $maxSize) {
            // Pastikan folder upload ada
            $uploadDir = '../uploads/forum/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $namafile = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '', basename($_FILES['media']['name']));
            $tujuan   = $uploadDir . $namafile;
            if (move_uploaded_file($_FILES['media']['tmp_name'], $tujuan)) {
                $file_url = $namafile;
            }
        }
    }

if ($isi !== '' || $file_url !== '') {
    $isi_esc = mysqli_real_escape_string($conn, $isi);
    $file_esc = mysqli_real_escape_string($conn, $file_url);
    mysqli_query($conn, "INSERT INTO forum_pesan (id_pengirim, role, isi_pesan, file_url, channel_rt) 
                         VALUES ('$id_user', '$role', '$isi_esc', '$file_esc', 'rt-40')");
}
    header("Location: forum.php"); exit;
}

$pesan = mysqli_query($conn, "SELECT f.*, 
    IFNULL(NULLIF(f.role, ''), 'masyarakat') as role,
    COALESCE(m.nama, r.nama, a.nama) as nama_pengirim
    FROM forum_pesan f
    LEFT JOIN masyarakat m ON f.id_pengirim = m.id_masyarakat AND (f.role = 'masyarakat' OR f.role = '' OR f.role IS NULL)
    LEFT JOIN rt r ON f.id_pengirim = r.id_rt AND f.role = 'rt'
    LEFT JOIN admin a ON f.id_pengirim = a.id_admin AND f.role = 'admin'
    WHERE f.channel_rt = 'rt-40'
    ORDER BY f.waktu_kirim ASC");

$page_title = "Forum Diskusi - SIPEMAS";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .chat-messages::-webkit-scrollbar{width:4px}
    .chat-messages::-webkit-scrollbar-thumb{background:var(--gray-300);border-radius:4px}
    .media-preview img{max-width:220px;border-radius:8px;margin-top:6px;cursor:pointer;}
    .media-preview video{max-width:220px;border-radius:8px;margin-top:6px;}
    #previewArea img,#previewArea video{max-width:120px;border-radius:8px;}
    .upload-btn{display:flex;align-items:center;gap:6px;padding:10px 14px;background:var(--gray-100);border:2px solid var(--gray-300);border-radius:9px;cursor:pointer;font-size:13px;font-weight:600;color:var(--gray-700);transition:all 0.2s;font-family:inherit;}
    .upload-btn:hover{background:var(--primary-light);border-color:var(--primary);color:var(--primary);}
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
      <?php if($role==='warga'): ?>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="pengaduan.php">Pengaduan Saya</a></li>
      <?php elseif($role==='rt'): ?>
      <li><a href="../rt/dashboard_rt.php">Dashboard RT</a></li>
      <?php elseif($role==='admin'): ?>
      <li><a href="../admin/dashboard_admin.php">Dashboard Admin</a></li>
      <?php endif; ?>
      <li><a href="forum.php" class="active">Forum</a></li>
    </ul>
    <div class="nav-actions">
      <div class="dropdown">
        <div class="user-avatar" style="background:<?= $role==='rt'?'#7c3aed':($role==='admin'?'#e02424':'var(--primary)') ?>;"><?= $inisial ?></div>
        <div class="dropdown-menu">
          <a href="#"><?= $role==='rt'?'🏠':($role==='admin'?'⚙️':'👤') ?> <?= htmlspecialchars($nama) ?></a>
          <a href="logout.php">🚪 Keluar</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="page-header-inner">
    <h1>💬 Forum Diskusi RT 40</h1>
    <p>Diskusi terbuka antara warga dan RT 40 – Desa Pekandangan</p>
  </div>
</div>

<div class="section" style="padding-top:32px;">
  <div class="section-inner">
    <div class="card">
      <div class="card-header">
        <div>
          <span class="card-title">💬 #rt-40-umum</span>
          <p style="font-size:12px;color:var(--gray-500);margin-top:2px;">RT 40 – Desa Pekandangan</p>
        </div>
        <span class="badge badge-green">● Online</span>
      </div>

      <!-- CHAT MESSAGES -->
      <div class="chat-messages" id="chatMessages" style="height:460px;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:14px;background:#fafbff;">
        <?php
        $imgs = ['jpg','jpeg','png','gif'];
        $vids = ['mp4','mov','avi','webm'];
        while ($f = mysqli_fetch_assoc($pesan)):
        $f_role = $f['role'] ?? 'masyarakat';
        if ($f_role == 'warga' || $f_role == '') { $f_role = 'masyarakat'; }
        $isOwn = ($f['id_pengirim'] == $id_user); 
        $ini2 = strtoupper(substr($f['nama_pengirim'] ?? '?', 0, 1));
        $bg2 = ['masyarakat'=>'#dbeafe', 'rt'=>'#ede9fe', 'admin'=>'#fee2e2'][$f_role] ?? '#dbeafe';
        $fc2 = ['masyarakat'=>'var(--primary)', 'rt'=>'#7c3aed', 'admin'=>'#e02424'][$f_role] ?? 'var(--primary)';
        $roleLabel = ['masyarakat'=>'Warga', 'rt'=>'Ketua RT 40', 'admin'=>'Admin'][$f_role] ?? 'Warga';
          $ext2  = strtolower(pathinfo($f['file_url'] ?? '', PATHINFO_EXTENSION));
        ?>
          <div class="chat-msg <?= $isOwn ? 'own' : '' ?>" style="display: flex; gap: 10px; align-items: flex-start; justify-content: <?= $isOwn ? 'flex-end' : 'flex-start' ?>; width: 100%;">
          <div style="width:36px;height:36px;background:<?=$bg2?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:<?=$fc2?>;flex-shrink:0;"><?=$ini2?></div>
          <div style="display: flex; flex-direction: column; width: 100%; align-items: <?= $isOwn ? 'flex-end' : 'flex-start' ?>;">
            <?php if (!$isOwn): ?>
            <div style="font-size:11px;color:var(--gray-500);margin-bottom:3px;font-weight:600;"><?= htmlspecialchars($f['nama_pengirim'] ?? '-') ?> <span style="opacity:0.7;">· <?=$roleLabel?></span></div>
            <?php endif; ?>
            <div style="padding:10px 14px;border-radius:14px;font-size:14px;line-height:1.5;background:<?=$isOwn?'var(--primary)':'white'?>;color:<?=$isOwn?'white':'var(--dark)'?>;box-shadow:0 1px 4px rgba(0,0,0,0.06);<?=$isOwn?'border-bottom-right-radius:3px':'border-bottom-left-radius:3px'?>;">
              <?php if ($f['isi_pesan']): ?>
              <div><?= nl2br(htmlspecialchars($f['isi_pesan'])) ?></div>
              <?php endif; ?>
              <?php if ($f['file_url']): ?>
              <div class="media-preview" style="margin-top:<?=$f['isi_pesan']?'8':'0'?>px;">
                <?php if (in_array($ext2, $imgs)): ?>
                <img src="../uploads/forum/<?= htmlspecialchars($f['file_url']) ?>" alt="foto" onclick="window.open(this.src)">
                <?php elseif (in_array($ext2, $vids)): ?>
                <video controls><source src="../uploads/forum/<?= htmlspecialchars($f['file_url']) ?>"></video>
                <?php else: ?>
                <a href="../uploads/forum/<?= htmlspecialchars($f['file_url']) ?>" target="_blank" style="color:<?=$isOwn?'#93c5fd':'var(--primary)'?>;font-size:13px;">📎 <?= htmlspecialchars($f['file_url']) ?></a>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </div>
            <div style="font-size:10px;color:var(--gray-500);margin-top:3px;"><?= date('H:i · d M', strtotime($f['waktu_kirim'])) ?></div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>

      <!-- INPUT AREA -->
      <div style="border-top:1px solid var(--gray-100);padding:14px 20px;background:white;">
        <!-- Preview file sebelum kirim -->
        <!-- FIX: hapus display:none ganda, pakai satu saja -->
        <div id="previewArea" style="display:none;margin-bottom:10px;padding:10px;background:var(--gray-100);border-radius:8px;align-items:center;gap:10px;flex-wrap:wrap;">
          <span style="font-size:13px;font-weight:600;color:var(--dark);">📎 File dipilih:</span>
          <div id="previewContent"></div>
          <button type="button" onclick="hapusFile()" style="margin-left:auto;background:none;border:none;color:var(--danger);font-size:18px;cursor:pointer;">✕</button>
        </div>

        <form method="POST" enctype="multipart/form-data" id="formChat">
          <div style="display:flex;gap:10px;align-items:flex-end;">
            <!-- FIX: gunakan <label> agar klik membuka dialog file -->
            <label for="mediaInput" class="upload-btn" title="Kirim foto/video">
              📎
              <input type="file" id="mediaInput" name="media" accept="image/*,video/*,.pdf" style="display:none;" onchange="previewFile(this)">
            </label>

            <textarea name="isi_pesan" id="msgInput" class="form-control" placeholder="Tulis pesan..." rows="1" style="resize:none;flex:1;min-height:44px;max-height:120px;overflow-y:auto;" onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('formChat').submit();}"></textarea>

            <button type="submit" class="btn btn-primary" style="height:44px;padding:0 20px;flex-shrink:0;">Kirim ➤</button>
          </div>
          <p style="font-size:11px;color:var(--gray-500);margin-top:6px;">Enter untuk kirim · Shift+Enter untuk baris baru · Format: JPG, PNG, GIF, MP4, MOV, PDF · Maks. 10MB</p>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
// Scroll ke bawah otomatis
var chat = document.getElementById('chatMessages');
chat.scrollTop = chat.scrollHeight;

function previewFile(input) {
  var file = input.files[0];
  if (!file) return;
  var area = document.getElementById('previewArea');
  var content = document.getElementById('previewContent');
  // FIX: gunakan 'flex' bukan 'block' agar layout align-items bekerja
  area.style.display = 'flex';
  content.innerHTML = '';
  if (file.type.startsWith('image/')) {
    var img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    content.appendChild(img);
  } else if (file.type.startsWith('video/')) {
    var vid = document.createElement('video');
    vid.src = URL.createObjectURL(file);
    vid.controls = true;
    content.appendChild(vid);
  } else {
    content.innerHTML = '<span style="font-size:13px;">📄 '+file.name+'</span>';
  }
}

function hapusFile() {
  document.getElementById('mediaInput').value = '';
  document.getElementById('previewArea').style.display = 'none';
  document.getElementById('previewContent').innerHTML = '';
}
</script>
</body>
</html>
