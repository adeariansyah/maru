-- Database MARU (Sistem Manajemen Ruangan)

CREATE DATABASE IF NOT EXISTS db_maru
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_maru;

-- 1. Tabel admin
CREATE TABLE IF NOT EXISTS admin (
  id_admin INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  CONSTRAINT uq_admin_username UNIQUE (username)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel ruangan
CREATE TABLE IF NOT EXISTS ruangan (
  id_ruangan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_ruangan VARCHAR(20) NOT NULL,
  nama_ruangan VARCHAR(100) NOT NULL,
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  deleted_at DATETIME NULL DEFAULT NULL,
  CONSTRAINT uq_ruangan_kode UNIQUE (kode_ruangan)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
  id_peminjaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_ruangan INT UNSIGNED NOT NULL,
  id_admin INT UNSIGNED NOT NULL,
  nama_peminjam VARCHAR(100) NOT NULL,
  kegiatan VARCHAR(255) NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  link_surat VARCHAR(255) NOT NULL,
  status ENUM('aktif', 'dibatalkan') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_peminjaman_ruangan
    FOREIGN KEY (id_ruangan) REFERENCES ruangan(id_ruangan)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_peminjaman_admin
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Dummy data
-- 1. Tabel Admin
INSERT INTO admin (username, password) VALUES
  ('admin', '$2y$12$l.oXLOE213sYymOgFi1U6..D4zWvH3ErBqgzxsONljvsIKRFg2tYK'); -- password: admin123#

-- 2. Tabel ruangan
INSERT INTO ruangan (kode_ruangan, nama_ruangan, status) VALUES
  ('I-2.1', 'Ruang teori lantai 2', 'aktif'),
  ('I-2.2', 'Ruang teori lantai 2', 'aktif'),
  ('I-3.1', 'Ruang teori lantai 3', 'aktif'),
  ('I-5.1', 'Perpustakaan', 'nonaktif'),
  ('I-5.2', 'Auditorium', 'aktif');

-- 3. Tabel peminjaman 
INSERT INTO peminjaman (
  id_ruangan,
  id_admin,
  nama_peminjam,
  kegiatan,
  tanggal_pinjam,
  jam_mulai,
  jam_selesai,
  link_surat,
  status
) VALUES
  (
    1,
    1,
    'UKM PROTIC',
    'Rapat rutin UKM',
    '2026-12-29',
    '08:00:00',
    '12:00:00',
    'https://drive.google.com',
    'aktif'
  ),
  (
    2,
    1,
    'BEM',
    'Rapat Koordinasi Kegiatan Mahasiswa',
    '2026-12-30',
    '13:00:00',
    '15:30:00',
    'https://drive.google.com',
    'aktif'
  ),
  (
    5,
    1,
    'HIMATRIS',
    'Diskusi Persiapan Diesnatalis Jurusan',
    '2026-12-31',
    '09:00:00',
    '11:00:00',
    'https://drive.google.com',
    'aktif'
  ),
  (
    3,
    1,
    'UKM Robotic',
    'Pelatihan Dasar Mikrokontroler',
    '2027-01-02',
    '13:30:00',
    '16:00:00',
    'https://drive.google.com',
    'aktif'
  ),
  (
    5,
    1,
    'Panitia Seminar Nasional',
    'Gladi Bersih Acara',
    '2027-01-03',
    '10:00:00',
    '12:00:00',
    'https://drive.google.com',
    'dibatalkan'
  );