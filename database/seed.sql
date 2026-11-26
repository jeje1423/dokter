<?php
/**
 * Data Awal (Seeder) Database
 * Sistem Informasi Rekam Medis Klinik Gigi Dinda Dental Smile Jambi
 */

USE `db_rekam_medis_gigi`;

-- 1. Insert Dokter Default
INSERT INTO `dokter` (`id`, `nama_dokter`, `no_hp`, `spesialisasi`, `status`) VALUES
(1, 'drg. Dinda Pratiwi, Sp.KG', '081234567890', 'Spesialis Konservasi Gigi', 'aktif'),
(2, 'drg. Ahmad Fauzan', '081298765432', 'Dokter Gigi Umum', 'aktif');

-- 2. Insert Users Default (Password default: 'password123' di-hash dengan PASSWORD_BCRYPT)
-- Admin: username 'admin' | Password: password123
-- Dokter 1: username 'drdinda' | Password: password123
-- Dokter 2: username 'drfauzan' | Password: password123
INSERT INTO `users` (`id`, `dokter_id`, `nama`, `username`, `password`, `role`, `status`) VALUES
(1, NULL, 'Administrator Klinik', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'aktif'),
(2, 1, 'drg. Dinda Pratiwi, Sp.KG', 'drdinda', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dokter', 'aktif'),
(3, 2, 'drg. Ahmad Fauzan', 'drfauzan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dokter', 'aktif');

-- 3. Insert Master Tindakan Default
INSERT INTO `tindakan` (`id`, `nama_tindakan`, `keterangan`, `status`) VALUES
(1, 'Pemeriksaan & Konsultasi', 'Konsultasi awal dan pemeriksaan gigi pasien', 'aktif'),
(2, 'Pembersihan Karang Gigi (Scaling)', 'Pembersihan kalkulus / karang gigi seluruh rahang', 'aktif'),
(3, 'Penambalan Gigi Sinar (Komposit)', 'Penambalan estetik gigi berlubang', 'aktif'),
(4, 'Pencabutan Gigi (Ekstraksi)', 'Pencabutan gigi sulung atau permanen tanpa komplikasi', 'aktif'),
(5, 'Perawatan Saluran Akar (PSA)', 'Perawatan endodontik gigi', 'aktif');

-- 4. Insert Contoh Pasien
INSERT INTO `pasien` (`id`, `no_rm`, `nik`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`) VALUES
(1, 'RM-2611-0001', '1571011234560001', 'Budi Santoso', 'L', 'Jambi', '1990-05-12', 'Jl. Jenderal Sudirman No. 12, Jambi', '081122334455'),
(2, 'RM-2611-0002', '1571026543210002', 'Siti Rahmawati', 'P', 'Jambi', '1995-08-20', 'Jl. Gatot Subroto No. 45, Jambi', '082233445566');
