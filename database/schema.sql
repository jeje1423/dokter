<?php
/**
 * Skema Database MySQL
 * Sistem Informasi Rekam Medis Klinik Gigi Dinda Dental Smile Jambi
 */

CREATE DATABASE IF NOT EXISTS `db_rekam_medis_gigi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `db_rekam_medis_gigi`;

-- 1. Tabel Dokter
CREATE TABLE IF NOT EXISTS `dokter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_dokter` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) DEFAULT NULL,
  `spesialisasi` VARCHAR(100) DEFAULT 'Dokter Gigi',
  `status` ENUM('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Users (Admin & Dokter)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `dokter_id` INT DEFAULT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','dokter') NOT NULL,
  `status` ENUM('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Pasien
CREATE TABLE IF NOT EXISTS `pasien` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no_rm` VARCHAR(20) NOT NULL UNIQUE,
  `nik` VARCHAR(16) DEFAULT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `tempat_lahir` VARCHAR(100) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(20) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Kunjungan Pasien
CREATE TABLE IF NOT EXISTS `kunjungan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pasien_id` INT NOT NULL,
  `tanggal_kunjungan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `keluhan_awal` TEXT DEFAULT NULL,
  `status` ENUM('menunggu','diperiksa','selesai') DEFAULT 'menunggu',
  `created_by` INT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_kunjungan_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_kunjungan_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Rekam Medis
CREATE TABLE IF NOT EXISTS `rekam_medis` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kunjungan_id` INT NOT NULL UNIQUE,
  `pasien_id` INT NOT NULL,
  `dokter_id` INT NOT NULL,
  `riwayat_penyakit` TEXT DEFAULT NULL,
  `hasil_pemeriksaan` TEXT NOT NULL,
  `diagnosis` TEXT NOT NULL,
  `catatan_dokter` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_rm_kunjungan` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rm_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rm_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Master Tindakan
CREATE TABLE IF NOT EXISTS `tindakan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_tindakan` VARCHAR(150) NOT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `status` ENUM('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Detail Tindakan (Relasi Rekam Medis <-> Tindakan)
CREATE TABLE IF NOT EXISTS `detail_tindakan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `rekam_medis_id` INT NOT NULL,
  `tindakan_id` INT NOT NULL,
  `keterangan` TEXT DEFAULT NULL,
  CONSTRAINT `fk_dt_rm` FOREIGN KEY (`rekam_medis_id`) REFERENCES `rekam_medis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dt_tindakan` FOREIGN KEY (`tindakan_id`) REFERENCES `tindakan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
