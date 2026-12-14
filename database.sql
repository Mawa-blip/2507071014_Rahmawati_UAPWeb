CREATE DATABASE IF NOT EXISTS db_uap_simevent CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_uap_simevent;

DROP TABLE IF EXISTS peserta_event;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_nama (nama)
) ENGINE=InnoDB;

CREATE TABLE peserta_event (
  id INT NOT NULL AUTO_INCREMENT,
  kode_tiket VARCHAR(20) NOT NULL,
  nama_peserta VARCHAR(100) NOT NULL,
  instansi VARCHAR(100) NOT NULL,
  jumlah_tiket INT NOT NULL,
  jenis_peserta VARCHAR(30) NOT NULL,
  fasilitas VARCHAR(150) DEFAULT NULL,
  tanggal_daftar DATE NOT NULL,
  jam_sesi TIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES
('EVT-VIP-01', 'Lan Ge', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-10', '08:00:00'),
('EVT-REG-02', 'Fa Hua', 'Institut Teknologi Sumatera', 2, 'Mahasiswa', 'Modul Workshop', '2026-12-10', '13:00:00'),
('EVT-REG-03', 'Nam', 'Umum / Lainnya', 1, 'Umum', 'Sertifikat Cetak, Makan Siang', '2026-12-11', '08:00:00'),
('EVT-WS-04', 'XingZhu', 'Universitas Teknokrat Indonesia', 1, 'Mahasiswa', 'Sertifikat Cetak', '2026-12-11', '13:00:00'),
('EVT-VIP-05', 'YaYa', 'Politeknik Negeri Lampung', 3, 'Umum', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-12', '08:00:00');
