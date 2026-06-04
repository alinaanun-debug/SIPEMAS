-- ============================================
-- SIPEMAS - Database Setup
-- Jalankan di phpMyAdmin: Import file ini
-- ============================================

CREATE DATABASE IF NOT EXISTS db_sipemas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sipemas;

-- Tabel RT (hanya RT 40)
CREATE TABLE IF NOT EXISTS rt (
  id_rt INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_rt VARCHAR(20) NOT NULL,
  wilayah VARCHAR(100),
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT NOW()
);

-- Tabel Masyarakat
CREATE TABLE IF NOT EXISTS masyarakat (
  id_masyarakat INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat TEXT,
  nomor_hp VARCHAR(20),
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  id_rt INT DEFAULT 1,
  created_at DATETIME DEFAULT NOW(),
  FOREIGN KEY (id_rt) REFERENCES rt(id_rt)
);

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Tabel Pengaduan
CREATE TABLE IF NOT EXISTS pengaduan (
  id_pengaduan INT AUTO_INCREMENT PRIMARY KEY,
  id_masyarakat INT NOT NULL,
  id_rt INT NOT NULL DEFAULT 1,
  judul VARCHAR(200) NOT NULL,
  isi TEXT NOT NULL,
  kategori VARCHAR(100),
  urgensi ENUM('Normal','Mendesak','Darurat') DEFAULT 'Normal',
  lampiran VARCHAR(255),
  tgl_pengaduan DATETIME DEFAULT NOW(),
  FOREIGN KEY (id_masyarakat) REFERENCES masyarakat(id_masyarakat),
  FOREIGN KEY (id_rt) REFERENCES rt(id_rt)
);

-- Tabel Laporan Pengaduan
CREATE TABLE IF NOT EXISTS laporan_pengaduan (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengaduan INT NOT NULL,
  id_masyarakat INT NOT NULL,
  id_rt INT NOT NULL DEFAULT 1,
  tgl_laporan DATETIME DEFAULT NOW(),
  status ENUM('Diterima','Diproses','Selesai','Ditolak') DEFAULT 'Diterima',
  tanggapan TEXT,
  FOREIGN KEY (id_pengaduan) REFERENCES pengaduan(id_pengaduan),
  FOREIGN KEY (id_masyarakat) REFERENCES masyarakat(id_masyarakat),
  FOREIGN KEY (id_rt) REFERENCES rt(id_rt)
);

-- Tabel Forum Pesan (dengan kolom file_url untuk foto/video)
CREATE TABLE IF NOT EXISTS forum_pesan (
  id_pesan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengirim INT NOT NULL,
  role ENUM('masyarakat','rt','admin') NOT NULL,
  isi_pesan TEXT,
  file_url VARCHAR(255) DEFAULT NULL,
  channel_rt VARCHAR(30) DEFAULT 'rt-40',
  waktu_kirim DATETIME DEFAULT NOW()
);

-- ============================================
-- DATA AWAL
-- ============================================

-- Admin (password: admin123)
INSERT INTO admin (nama, username, password) VALUES
('Administrator SIPEMAS', 'admin', MD5('admin123'));

-- RT 40 saja (password: rt40pass)
INSERT INTO rt (nama, no_rt, wilayah, username, password) VALUES
('Pak Sudarman', 'RT 40', 'Desa Pekandangan', 'rt40', MD5('rt40pass'));

-- Warga demo (password: warga123)
INSERT INTO masyarakat (nama, alamat, nomor_hp, username, password, id_rt) VALUES
('Budi Santoso', 'Jl. Mawar No.5, RT 40 Pekandangan', '08123456789', 'warga1', MD5('warga123'), 1),
('Siti Rahayu', 'Jl. Melati No.12, RT 40 Pekandangan', '08234567890', 'siti', MD5('warga123'), 1);

-- Contoh pengaduan
INSERT INTO pengaduan (id_masyarakat, id_rt, judul, isi, kategori, urgensi) VALUES
(1, 1, 'Jalan berlubang di depan Gang Mawar', 'Kondisi jalan berlubang sudah 2 bulan tidak diperbaiki dan berbahaya.', 'Infrastruktur', 'Mendesak'),
(2, 1, 'Lampu jalan padam di Blok A', 'Lampu tidak menyala sudah seminggu, gelap dan rawan kejahatan.', 'Penerangan', 'Normal');

-- Laporan dari pengaduan
INSERT INTO laporan_pengaduan (id_pengaduan, id_masyarakat, id_rt, status, tanggapan) VALUES
(1, 1, 1, 'Diproses', 'Sudah ditinjau, perbaikan dijadwalkan minggu depan.'),
(2, 2, 1, 'Selesai', 'Lampu sudah diperbaiki oleh petugas PLN. Terima kasih.');

-- Contoh pesan forum
INSERT INTO forum_pesan (id_pengirim, role, isi_pesan, channel_rt) VALUES
(1, 'rt', 'Selamat datang di Forum Diskusi RT 40 Desa Pekandangan! Silakan gunakan forum ini untuk berdiskusi dan menyampaikan informasi.', 'rt-40'),
(1, 'masyarakat', 'Terima kasih Pak RT! Senang ada platform seperti ini 🙏', 'rt-40'),
(2, 'masyarakat', 'Pak RT, kapan jadwal posyandu bulan ini?', 'rt-40'),
(1, 'rt', 'Posyandu insyaAllah Kamis depan jam 09.00 di balai desa. Mohon hadir ya Bu 🏥', 'rt-40');

-- ============================================
-- PATCH: Tambah kolom yang dibutuhkan (jalankan jika database sudah ada)
-- ============================================

-- Tambah kolom foto_bukti dan lokasi di tabel pengaduan (jika belum ada)
ALTER TABLE pengaduan 
  ADD COLUMN IF NOT EXISTS foto_bukti VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS lokasi VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS tujuan_rt VARCHAR(20) DEFAULT 'rt40',
  ADD COLUMN IF NOT EXISTS status ENUM('diterima','diproses','selesai','ditolak') DEFAULT 'diterima';
