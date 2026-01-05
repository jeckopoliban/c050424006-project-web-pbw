-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.2 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db-sinida
DROP DATABASE IF EXISTS `db-sinida`;
CREATE DATABASE IF NOT EXISTS `db-sinida` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db-sinida`;

-- Dumping structure for table db-sinida.absensi
DROP TABLE IF EXISTS `absensi`;
CREATE TABLE IF NOT EXISTS `absensi` (
  `ID_ABSEN` int NOT NULL AUTO_INCREMENT,
  `NIS` int DEFAULT NULL,
  `NUPTK` int DEFAULT NULL,
  `KODE_MAPEL` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ID_KELAS` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TGL_ABSEN` date DEFAULT NULL,
  `SESI` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `STATUS` varchar(1) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `KETERANGAN` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`ID_ABSEN`),
  KEY `FK_DIBUKA` (`KODE_MAPEL`),
  KEY `FK_DILAKSANAKAN` (`ID_KELAS`),
  KEY `FK_MENCATAT` (`NUPTK`),
  KEY `FK_TERDATA` (`NIS`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.absensi: ~29 rows (approximately)
DELETE FROM `absensi`;
INSERT INTO `absensi` (`ID_ABSEN`, `NIS`, `NUPTK`, `KODE_MAPEL`, `ID_KELAS`, `TGL_ABSEN`, `SESI`, `STATUS`, `KETERANGAN`) VALUES
	(1, 20015, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'H', 'Hadir'),
	(2, 20016, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'I', 'Lomba Sekolah'),
	(3, 20017, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'H', 'Hadir'),
	(4, 20018, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'H', 'Hadir'),
	(5, 20019, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'H', 'Hadir'),
	(6, 20020, 10003, 'BIND', 'XII', '2024-01-17', '07:00-08:30', 'H', 'Hadir'),
	(7, 20001, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'H', 'Hadir'),
	(8, 20002, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'H', 'Hadir'),
	(9, 20003, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'S', 'Sakit Demam'),
	(10, 20004, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'H', 'Hadir'),
	(11, 20005, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'I', 'Izin Keluarga'),
	(12, 20006, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'H', 'Hadir'),
	(13, 20007, 10001, 'MTK', 'X', '2024-01-15', '07:00-08:30', 'A', 'Tanpa Keterangan'),
	(14, 20008, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'H', 'Hadir'),
	(15, 20009, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'H', 'Hadir'),
	(16, 20010, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'A', 'Tanpa Keterangan'),
	(17, 20011, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'H', 'Hadir'),
	(18, 20012, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'H', 'Hadir'),
	(19, 20013, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'S', 'Sakit Perut'),
	(20, 20014, 10002, 'BIG', 'XI', '2024-01-16', '08:30-10:00', 'H', 'Hadir'),
	(23, 20001, 10001, 'BIG', 'X', '2025-12-23', NULL, 'I', 'Check-up kesehatan'),
	(24, 20001, 10002, 'AGM', 'X', '2025-12-23', NULL, 'I', 'Check-up kesehatan'),
	(25, 20001, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'S', NULL),
	(26, 20002, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(27, 20003, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(28, 20004, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(29, 20005, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(30, 20006, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(31, 20007, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(32, 2121, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL),
	(33, 20001, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'H', NULL),
	(34, 20002, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'I', NULL),
	(35, 20003, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'S', 'Sakit DBD'),
	(36, 20004, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'H', NULL),
	(37, 20005, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'I', NULL),
	(38, 20006, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'H', NULL),
	(39, 20007, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'A', 'Terlambat 30 menit'),
	(40, 111, 10001, 'MTK', 'X', '2026-01-05', '07:00:00-08:30:00', 'H', NULL),
	(41, 111, 10001, 'MTK', 'X', '2025-12-29', '07:00:00-08:30:00', 'H', NULL);

-- Dumping structure for table db-sinida.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.cache: ~0 rows (approximately)
DELETE FROM `cache`;

-- Dumping structure for table db-sinida.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.cache_locks: ~0 rows (approximately)
DELETE FROM `cache_locks`;

-- Dumping structure for event db-sinida.ev_bersihkan_log_tahunan
DROP EVENT IF EXISTS `ev_bersihkan_log_tahunan`;
DELIMITER //
CREATE EVENT `ev_bersihkan_log_tahunan` ON SCHEDULE EVERY 1 YEAR STARTS '2025-12-23 17:09:39' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
DELETE FROM log_aktivitas
WHERE TGL_LOG < DATE_SUB(NOW(), INTERVAL 1 YEAR);
END//
DELIMITER ;

-- Dumping structure for table db-sinida.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for function db-sinida.f_cek_ketuntasan
DROP FUNCTION IF EXISTS `f_cek_ketuntasan`;
DELIMITER //
CREATE FUNCTION `f_cek_ketuntasan`(`nilai_akhir` INT) RETURNS varchar(20) CHARSET utf8mb4 COLLATE utf8mb4_general_ci
    DETERMINISTIC
BEGIN
DECLARE status VARCHAR(20);
DECLARE kkm_standar INT DEFAULT 75;
IF nilai_akhir >= kkm_standar THEN
SET status = 'TUNTAS';
ELSE
SET status = 'REMEDIAL';
END IF;
RETURN status;
END//
DELIMITER ;

-- Dumping structure for function db-sinida.f_get_predikat
DROP FUNCTION IF EXISTS `f_get_predikat`;
DELIMITER //
CREATE FUNCTION `f_get_predikat`(`nilai_akhir` INT) RETURNS char(1) CHARSET utf8mb4 COLLATE utf8mb4_general_ci
    DETERMINISTIC
BEGIN
DECLARE huruf CHAR(1);
IF nilai_akhir >= 90 THEN SET huruf = 'A';
ELSEIF nilai_akhir >= 80 THEN SET huruf = 'B';
ELSEIF nilai_akhir >= 75 THEN SET huruf = 'C';
ELSEIF nilai_akhir >= 60 THEN SET huruf = 'D';
ELSE SET huruf = 'E';
END IF;
RETURN huruf;
END//
DELIMITER ;

-- Dumping structure for function db-sinida.f_label_kehadiran
DROP FUNCTION IF EXISTS `f_label_kehadiran`;
DELIMITER //
CREATE FUNCTION `f_label_kehadiran`(`jum_hadir` INT, `jum_pertemuan` INT) RETURNS varchar(20) CHARSET utf8mb4 COLLATE utf8mb4_general_ci
    DETERMINISTIC
BEGIN
DECLARE persentase DECIMAL(5,2);
DECLARE label VARCHAR(20);
IF jum_pertemuan = 0 THEN RETURN '-'; END IF;
SET persentase = (jum_hadir / jum_pertemuan) * 100;
IF persentase >= 90 THEN SET label = 'Sangat Rajin';
ELSEIF persentase >= 80 THEN SET label = 'Cukup Baik';
ELSEIF persentase >= 70 THEN SET label = 'Kurang';
ELSE SET label = 'BERMASALAH';
END IF;
RETURN label;
END//
DELIMITER ;

-- Dumping structure for table db-sinida.guru
DROP TABLE IF EXISTS `guru`;
CREATE TABLE IF NOT EXISTS `guru` (
  `NUPTK` int NOT NULL,
  `NAMA_GURU` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JK` varchar(1) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TEMPAT_LAHIR` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TGL_LAHIR` date DEFAULT NULL,
  `NO_HP` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `EMAIL` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`NUPTK`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.guru: ~5 rows (approximately)
DELETE FROM `guru`;
INSERT INTO `guru` (`NUPTK`, `NAMA_GURU`, `JK`, `TEMPAT_LAHIR`, `TGL_LAHIR`, `NO_HP`, `EMAIL`) VALUES
	(10001, 'Ahmad Fauzi', 'L', 'Bandung', '1985-01-10', '08581123891', 'ahmad@guru.id'),
	(10002, 'Siti Aminah', 'P', 'Jakarta', '1987-03-12', '0822222222', 'siti@guru.id'),
	(10003, 'Budi Santoso', 'L', 'Semarang', '1984-05-20', '0833333333', 'budi@guru.id'),
	(10004, 'Nur Hasanah', 'P', 'Yogyakarta', '1990-08-15', '0844444444', 'nur@guru.id'),
	(10005, 'Rizki Pratama', 'L', 'Surabaya', '1988-11-25', '0855555555', 'rizki@guru.id');

-- Dumping structure for table db-sinida.jadwal_mapel
DROP TABLE IF EXISTS `jadwal_mapel`;
CREATE TABLE IF NOT EXISTS `jadwal_mapel` (
  `ID_JADWAL` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `NUPTK` int DEFAULT NULL,
  `KODE_MAPEL` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ID_KELAS` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TAHUN_AJARAN` varchar(9) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '2023/2024',
  `HARI` varchar(6) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JAM_MULAI` time DEFAULT NULL,
  `JAM_SELESAI` time DEFAULT NULL,
  PRIMARY KEY (`ID_JADWAL`),
  KEY `FK_MENENTUKAN` (`KODE_MAPEL`),
  KEY `FK_MENETAPKAN` (`ID_KELAS`),
  KEY `FK_MENUGASKAN` (`NUPTK`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.jadwal_mapel: ~2 rows (approximately)
DELETE FROM `jadwal_mapel`;
INSERT INTO `jadwal_mapel` (`ID_JADWAL`, `NUPTK`, `KODE_MAPEL`, `ID_KELAS`, `TAHUN_AJARAN`, `HARI`, `JAM_MULAI`, `JAM_SELESAI`) VALUES
	('J001', 10001, 'MTK', 'X', '2025/2026', 'Senin', '07:00:00', '08:29:00'),
	('J002', 10002, 'BIG', 'XI', '2023/2024', 'Selasa', '08:30:00', '10:00:00'),
	('J003', 10003, 'BIND', 'X', '2025/2026', 'Selasa', '08:30:00', '10:00:00'),
	('J005', 10002, 'BIG', 'XI', '2025/2026', 'Rabu', '07:59:00', '09:59:00'),
	('J006', 10004, 'BIG', 'X', '2025/2026', 'Senin', '09:28:00', '10:32:00');

-- Dumping structure for table db-sinida.jadwal_sesi
DROP TABLE IF EXISTS `jadwal_sesi`;
CREATE TABLE IF NOT EXISTS `jadwal_sesi` (
  `ID_SESI` int unsigned NOT NULL AUTO_INCREMENT,
  `ID_JADWAL` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NO_SESI` int NOT NULL,
  `TANGGAL` date NOT NULL,
  `JAM_MULAI` time DEFAULT NULL,
  `JAM_SELESAI` time DEFAULT NULL,
  PRIMARY KEY (`ID_SESI`),
  UNIQUE KEY `jadwal_sesi_id_jadwal_no_sesi_unique` (`ID_JADWAL`,`NO_SESI`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.jadwal_sesi: ~10 rows (approximately)
DELETE FROM `jadwal_sesi`;
INSERT INTO `jadwal_sesi` (`ID_SESI`, `ID_JADWAL`, `NO_SESI`, `TANGGAL`, `JAM_MULAI`, `JAM_SELESAI`) VALUES
	(1, 'J004', 1, '2026-01-08', '09:17:00', '10:23:00'),
	(2, 'J004', 2, '2026-01-15', '09:17:00', '10:23:00'),
	(3, 'J004', 3, '2026-01-22', '09:17:00', '10:23:00'),
	(4, 'J004', 4, '2026-01-15', '10:00:00', '11:30:00'),
	(5, 'J004', 5, '2026-01-22', '10:00:00', '11:30:00'),
	(6, 'J001', 1, '2025-12-22', '07:00:00', '08:30:00'),
	(7, 'J001', 2, '2025-12-29', '07:00:00', '08:30:00'),
	(8, 'J001', 3, '2026-01-05', '07:00:00', '08:30:00'),
	(9, 'J001', 4, '2026-01-12', '07:00:00', '08:30:00'),
	(10, 'J001', 5, '2026-01-19', '07:00:00', '08:30:00'),
	(11, 'J002', 1, '2026-01-06', '08:30:00', '10:00:00'),
	(12, 'J002', 2, '2026-01-13', '08:30:00', '10:00:00'),
	(16, 'J003', 1, '2025-12-30', '08:30:00', '10:00:00'),
	(17, 'J003', 2, '2026-01-06', '08:30:00', '10:00:00'),
	(18, 'J003', 3, '2026-01-13', '08:30:00', '10:00:00'),
	(19, 'J005', 1, '2026-01-28', '07:59:00', '09:59:00'),
	(20, 'J005', 2, '2026-02-04', '07:59:00', '09:59:00'),
	(26, 'J006', 1, '2025-12-29', '09:28:00', '10:32:00'),
	(27, 'J006', 2, '2026-01-05', '09:28:00', '10:32:00'),
	(28, 'J006', 3, '2026-01-12', '09:28:00', '10:32:00');

-- Dumping structure for table db-sinida.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.jobs: ~0 rows (approximately)
DELETE FROM `jobs`;

-- Dumping structure for table db-sinida.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.job_batches: ~0 rows (approximately)
DELETE FROM `job_batches`;

-- Dumping structure for table db-sinida.kelas
DROP TABLE IF EXISTS `kelas`;
CREATE TABLE IF NOT EXISTS `kelas` (
  `ID_KELAS` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `NAMA_KELAS` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`ID_KELAS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.kelas: ~3 rows (approximately)
DELETE FROM `kelas`;
INSERT INTO `kelas` (`ID_KELAS`, `NAMA_KELAS`) VALUES
	('X', 'Kelas X'),
	('XI', 'Kelas XI'),
	('XII', 'Kelas XII');

-- Dumping structure for table db-sinida.log_aktivitas
DROP TABLE IF EXISTS `log_aktivitas`;
CREATE TABLE IF NOT EXISTS `log_aktivitas` (
  `ID_LOG` int NOT NULL AUTO_INCREMENT,
  `TGL_LOG` datetime DEFAULT CURRENT_TIMESTAMP,
  `USER_ACTION` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JENIS_AKSI` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_TABEL` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DESKRIPSI` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`ID_LOG`)
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.log_aktivitas: ~81 rows (approximately)
DELETE FROM `log_aktivitas`;
INSERT INTO `log_aktivitas` (`ID_LOG`, `TGL_LOG`, `USER_ACTION`, `JENIS_AKSI`, `NAMA_TABEL`, `DESKRIPSI`) VALUES
	(3, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(4, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(5, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(6, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(7, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(8, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(9, '2026-01-01 23:25:26', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(10, '2026-01-01 15:25:26', 'ahmad', 'INSERT', 'ABSENSI', 'Pencatatan absensi batch siswa oleh Ahmad Fauzi'),
	(11, '2026-01-02 09:07:54', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(12, '2026-01-02 19:03:57', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(13, '2026-01-02 19:03:57', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(14, '2026-01-02 19:11:49', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(15, '2026-01-02 19:12:09', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(16, '2026-01-02 19:18:48', NULL, 'DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran'),
	(17, '2026-01-02 19:20:36', NULL, 'DELETE', 'MAPEL', 'Terjadi penghapusan mata pelajaran'),
	(18, '2026-01-02 19:21:45', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(19, '2026-01-02 19:21:56', NULL, 'DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran'),
	(20, '2026-01-02 19:49:34', NULL, 'DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran'),
	(21, '2026-01-02 19:49:40', NULL, 'DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran'),
	(22, '2026-01-02 19:51:36', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(23, '2026-01-02 21:01:10', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(24, '2026-01-02 21:01:26', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(25, '2026-01-02 22:10:18', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(26, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(27, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(28, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(29, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(30, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(31, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(32, '2026-01-02 22:11:02', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(33, '2026-01-02 21:11:02', 'ahmad', 'INSERT', 'ABSENSI', 'Pencatatan absensi batch siswa oleh Ahmad Fauzi'),
	(34, '2026-01-02 22:12:58', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(35, '2026-01-03 13:47:22', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(36, '2026-01-03 13:47:53', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(37, '2026-01-03 13:47:53', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(38, '2026-01-03 13:47:53', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(39, '2026-01-03 13:49:21', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(40, '2026-01-03 13:49:21', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(41, '2026-01-03 13:49:21', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(42, '2026-01-03 13:56:45', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(43, '2026-01-03 13:56:45', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(44, '2026-01-03 13:56:45', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(45, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(46, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(47, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(48, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(49, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(50, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(51, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(52, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(53, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(54, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(55, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(56, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(57, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(58, '2026-01-03 13:58:24', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(59, '2026-01-03 13:59:00', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(60, '2026-01-03 13:59:36', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(61, '2026-01-03 14:12:30', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(62, '2026-01-03 14:12:30', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(63, '2026-01-03 14:14:01', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(64, '2026-01-03 14:14:01', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(65, '2026-01-03 14:14:01', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(66, '2026-01-03 15:17:53', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(67, '2026-01-03 15:21:26', NULL, 'DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran'),
	(68, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(69, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(70, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(71, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(72, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(73, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(74, '2026-01-04 13:29:59', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(75, '2026-01-04 13:29:59', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(76, '2026-01-04 12:29:59', 'ahmad', 'INSERT', 'ABSENSI', 'Pencatatan absensi batch siswa oleh Ahmad Fauzi'),
	(77, '2026-01-04 22:48:36', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(78, '2026-01-04 22:48:40', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(79, '2026-01-05 00:58:42', NULL, 'UPDATE', 'GURU', 'Terjadi perubahan data guru'),
	(80, '2026-01-05 01:42:13', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(81, '2026-01-05 01:42:13', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(82, '2026-01-05 01:42:53', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(83, '2026-01-05 01:42:53', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(84, '2026-01-05 01:42:53', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(85, '2026-01-05 01:56:08', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(86, '2026-01-05 01:56:19', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(87, '2026-01-05 01:56:19', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(88, '2026-01-05 01:56:19', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(89, '2026-01-05 01:56:19', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(90, '2026-01-05 01:56:20', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(91, '2026-01-05 01:56:20', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(92, '2026-01-05 01:56:20', NULL, 'DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa'),
	(93, '2026-01-05 02:03:15', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(94, '2026-01-05 02:03:15', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(95, '2026-01-05 02:03:55', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(96, '2026-01-05 02:03:55', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(97, '2026-01-05 03:21:04', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(98, '2026-01-05 03:23:02', NULL, 'UPDATE', 'JADWAL', 'Terjadi perubahan jadwal pelajaran'),
	(99, '2026-01-05 03:32:19', NULL, 'UPDATE', 'JADWAL', 'Terjadi perubahan jadwal pelajaran'),
	(100, '2026-01-05 05:43:31', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(101, '2026-01-05 05:44:33', NULL, 'UPDATE', 'SISWA', 'Terjadi perubahan data siswa'),
	(102, '2026-01-05 05:51:29', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(103, '2026-01-05 05:52:05', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(104, '2026-01-05 05:52:43', NULL, 'UPDATE', 'SISWA', 'Terjadi perubahan data siswa'),
	(105, '2026-01-05 05:54:22', NULL, 'INSERT', 'GURU', 'Terjadi penambahan data guru baru'),
	(106, '2026-01-05 05:54:45', NULL, 'UPDATE', 'GURU', 'Terjadi perubahan data guru'),
	(107, '2026-01-05 05:55:05', NULL, 'DELETE', 'GURU', 'Terjadi penghapusan data guru'),
	(108, '2026-01-05 05:56:02', NULL, 'INSERT', 'KELAS', 'Terjadi penambahan data kelas'),
	(109, '2026-01-05 05:56:19', NULL, 'UPDATE', 'KELAS', 'Terjadi perubahan data kelas'),
	(110, '2026-01-05 05:56:25', NULL, 'DELETE', 'KELAS', 'Terjadi penghapusan data kelas'),
	(111, '2026-01-05 05:56:57', NULL, 'INSERT', 'MAPEL', 'Terjadi penambahan mata pelajaran'),
	(112, '2026-01-05 05:57:32', NULL, 'UPDATE', 'MAPEL', 'Terjadi perubahan mata pelajaran'),
	(113, '2026-01-05 05:57:39', NULL, 'DELETE', 'MAPEL', 'Terjadi penghapusan mata pelajaran'),
	(114, '2026-01-05 06:00:04', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(115, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(116, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(117, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(118, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(119, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(120, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(121, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(122, '2026-01-05 06:15:53', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(123, '2026-01-05 06:15:53', 'ahmad', 'INSERT', 'ABSENSI', 'Pencatatan absensi batch siswa oleh Ahmad Fauzi'),
	(124, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(125, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(126, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(127, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(128, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(129, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(130, '2026-01-05 06:16:23', NULL, 'UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi'),
	(131, '2026-01-05 06:16:23', NULL, 'INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa'),
	(132, '2026-01-05 06:16:23', 'ahmad', 'INSERT', 'ABSENSI', 'Pencatatan absensi batch siswa oleh Ahmad Fauzi'),
	(133, '2026-01-05 06:18:08', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(134, '2026-01-05 06:18:08', NULL, 'UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa'),
	(135, '2026-01-05 06:18:08', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(136, '2026-01-05 06:18:08', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(137, '2026-01-05 06:18:08', NULL, 'INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa'),
	(138, '2026-01-05 06:28:49', NULL, 'INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran'),
	(139, '2026-01-05 07:46:05', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru'),
	(140, '2026-01-05 07:51:10', NULL, 'DELETE', 'SISWA', 'Terjadi penghapusan data siswa'),
	(141, '2026-01-05 07:51:42', NULL, 'INSERT', 'SISWA', 'Terjadi penambahan data siswa baru');

-- Dumping structure for table db-sinida.matapelajaran
DROP TABLE IF EXISTS `matapelajaran`;
CREATE TABLE IF NOT EXISTS `matapelajaran` (
  `KODE_MAPEL` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `NUPTK` int DEFAULT NULL,
  `NAMA_MAPEL` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`KODE_MAPEL`),
  KEY `FK_MENGAMPU` (`NUPTK`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.matapelajaran: ~4 rows (approximately)
DELETE FROM `matapelajaran`;
INSERT INTO `matapelajaran` (`KODE_MAPEL`, `NUPTK`, `NAMA_MAPEL`) VALUES
	('BIG', 10002, 'Bahasa Inggris'),
	('BIND', 10003, 'Bahasa Indonesia'),
	('MTK', 10001, 'Matematika');

-- Dumping structure for table db-sinida.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.migrations: ~6 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_12_29_000000_create_sessions_table', 2),
	(5, '2025_12_30_000001_add_tanggal_to_jadwal_mapel', 3),
	(6, '2025_12_30_000002_create_jadwal_sesi_table', 4),
	(9, '2025_12_31_000005_create_settings_table', 5),
	(10, '2026_01_01_000003_update_legacy_user_table', 6);

-- Dumping structure for table db-sinida.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.password_reset_tokens: ~0 rows (approximately)
DELETE FROM `password_reset_tokens`;

-- Dumping structure for table db-sinida.penilaian
DROP TABLE IF EXISTS `penilaian`;
CREATE TABLE IF NOT EXISTS `penilaian` (
  `KODE_MAPEL` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `NIS` int NOT NULL,
  `NUPTK` int DEFAULT NULL,
  `SEMESTER` varchar(8) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TAHUN_AJARAN` varchar(9) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '2023/2024',
  `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
  `NILAI_PTS` decimal(5,0) DEFAULT NULL,
  `NILAI_PAS` decimal(5,0) DEFAULT NULL,
  `TGL_INPUT` date DEFAULT NULL,
  KEY `FK_MENGINPUT` (`NUPTK`),
  KEY `FK_PENILAIAN` (`KODE_MAPEL`),
  KEY `FK_PENILAIAN2` (`NIS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.penilaian: ~8 rows (approximately)
DELETE FROM `penilaian`;
INSERT INTO `penilaian` (`KODE_MAPEL`, `NIS`, `NUPTK`, `SEMESTER`, `TAHUN_AJARAN`, `NILAI_TUGAS`, `NILAI_PTS`, `NILAI_PAS`, `TGL_INPUT`) VALUES
	('MTK', 20001, 10001, 'Ganjil', '2025/2026', 92, 84, 88, '2026-01-05'),
	('MTK', 20002, 10001, 'Ganjil', '2025/2026', 87, 90, 77, '2026-01-05'),
	('MTK', 20003, 10001, 'Ganjil', '2025/2026', 88, 78, 90, '2026-01-05'),
	('MTK', 20004, 10001, 'Ganjil', '2025/2026', 98, 87, 90, '2026-01-05'),
	('MTK', 20005, 10001, 'Ganjil', '2025/2026', 75, 65, 66, '2026-01-05');

-- Dumping structure for table db-sinida.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.sessions: ~1 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('5v75aKlN7b2QqTv0wVtihiniwr7Ym6Z2YJAM2YUk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Herd/1.22.1 Chrome/120.0.6099.291 Electron/28.2.5 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTDNleVMyMmJ1RWJRdHMwWlJNR1k5SG9qM0xlNWVjR2FIaElUUURGNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1767572361),
	('9cSOwrQGhITFBbWn7K4J0yVvZFuNdbFkCFzIQe7i', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Herd/1.22.1 Chrome/120.0.6099.291 Electron/28.2.5 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTm1sNU9YZDVLQkZIQ0FTZW1ESU9jbTJIelRtYmQwOHVKSEdiekVEOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QvP2hlcmQ9cHJldmlldyI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767570168),
	('ikV4HNLmBUM23x09Ey6MNTEX3AKrkXYSUAR1Bgcb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXlSYjVUUDgxaGd6YVJUN2lrRzM3WXRYcGtJdXVickJaMWYxQ3RqMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1767572509),
	('Lx4lFVg76NG8T8SQByUL4pwDs02sdq2vKurOquMk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Herd/1.22.1 Chrome/120.0.6099.291 Electron/28.2.5 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiazJHR21qczdDV2V6OFE5NHhRbGdDbHJWWlhuWk1Jd0xRQUtYMHVYSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QvP2hlcmQ9cHJldmlldyI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767572361),
	('POHondt7F7NaACiaTC3WZVRdU4PlmSEWwumHh2tA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Herd/1.22.1 Chrome/120.0.6099.291 Electron/28.2.5 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSlBjbXJKT1R3bUJBZmVJcTZVUVdNeWo4N3pwN0RpTnhnS1lrTFVDSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1767570168),
	('XxDSGeoPKWhRkgNp4nTXOFBzCmlT1BCjMnt76wQW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiak1WSFIwQlFBQlZlejBkdktmNXFoWm14UWdWOUpEbkNaaXJZMWdpdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vamVja29tYWNobGlzdHlvYXJyaXpraV9jMDUwNDI0MDA2LnRlc3QiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1767593901);

-- Dumping structure for table db-sinida.settings
DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.settings: ~7 rows (approximately)
DELETE FROM `settings`;
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
	(1, 'enable_sesi', '1', '2025-12-31 13:17:13', '2026-01-04 17:40:55'),
	(2, 'batas_upload_pts', '2026-01-06T01:29', '2025-12-31 13:17:13', '2026-01-04 17:30:04'),
	(3, 'batas_upload_pas', '2026-01-06T01:30', '2025-12-31 13:17:13', '2026-01-04 17:30:04'),
	(4, 'semester_aktif', 'Ganjil', '2025-12-31 13:17:13', '2026-01-04 17:40:55'),
	(5, 'status_semester', 'aktif', '2026-01-02 00:01:34', '2026-01-02 00:01:34'),
	(6, 'tahun_ajaran_aktif', '2025/2026', '2026-01-02 01:00:36', '2026-01-04 17:40:55'),
	(7, 'batas_upload_nilai', '2026-01-07T06:07', '2026-01-04 17:54:59', '2026-01-04 22:07:26');

-- Dumping structure for table db-sinida.siswa
DROP TABLE IF EXISTS `siswa`;
CREATE TABLE IF NOT EXISTS `siswa` (
  `NIS` int NOT NULL,
  `ID_KELAS` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_SISWA` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JK` varchar(1) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TEMPAT_LAHIR` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TGL_LAHIR` date DEFAULT NULL,
  `NO_HP` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `EMAIL` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ALAMAT` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`NIS`),
  KEY `FK_TERDAFTAR` (`ID_KELAS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.siswa: ~19 rows (approximately)
DELETE FROM `siswa`;
INSERT INTO `siswa` (`NIS`, `ID_KELAS`, `NAMA_SISWA`, `JK`, `TEMPAT_LAHIR`, `TGL_LAHIR`, `NO_HP`, `EMAIL`, `ALAMAT`) VALUES
	(111, 'X', 'MUHAMMAD ANDI S', 'L', 'MAKASSAR', '2007-12-05', '08581123891', 'mandi@siswa.id', 'Banjarmasin'),
	(112, 'X', 'ARI', 'L', NULL, NULL, NULL, NULL, NULL),
	(20001, 'X', 'Andi Saputra', 'L', 'Bandung', '2008-01-01', '0819000001', 'andi@siswa.id', 'Bandung'),
	(20002, 'X', 'Bela Putri', 'P', 'Bandung', '2008-02-02', '0819000002', 'bela@siswa.id', 'Bandung'),
	(20003, 'X', 'Cahyo', 'L', 'Bandung', '2008-03-03', '0819000003', 'cahyo@siswa.id', 'Bandung'),
	(20004, 'X', 'Dina', 'P', 'Bandung', '2008-04-04', '0819000004', 'dina@siswa.id', 'Bandung'),
	(20005, 'X', 'Eko', 'L', 'Bandung', '2008-05-05', '0819000005', 'eko@siswa.id', 'Bandung'),
	(20006, 'X', 'Fani', 'P', 'Bandung', '2008-06-06', '0819000006', 'fani@siswa.id', 'Bandung'),
	(20007, 'X', 'Gilang', 'L', 'Bandung', '2008-07-07', '0819000007', 'gilang@siswa.id', 'Bandung'),
	(20008, 'XI', 'Hana', 'P', 'Jakarta', '2007-01-01', '0819000008', 'hana@siswa.id', 'Jakarta'),
	(20009, 'XI', 'Indra', 'L', 'Jakarta', '2007-02-02', '0819000009', 'indra@siswa.id', 'Jakarta'),
	(20010, 'XI', 'Joko', 'L', 'Jakarta', '2007-03-03', '0819000010', 'joko@siswa.id', 'Jakarta'),
	(20011, 'XI', 'Kiki', 'P', 'Jakarta', '2007-04-04', '0819000011', 'kiki@siswa.id', 'Jakarta'),
	(20012, 'XI', 'Lutfi', 'L', 'Jakarta', '2007-05-05', '0819000012', 'lutfi@siswa.id', 'Jakarta'),
	(20013, 'XI', 'Mira', 'P', 'Jakarta', '2007-06-06', '0819000013', 'mira@siswa.id', 'Jakarta'),
	(20014, 'XI', 'Nanda', 'L', 'Jakarta', '2007-07-07', '0819000014', 'nanda@siswa.id', 'Jakarta'),
	(20015, 'XII', 'Oki', 'L', 'Surabaya', '2006-01-01', '0819000015', 'oki@siswa.id', 'Surabaya'),
	(20016, 'XII', 'Putri', 'P', 'Surabaya', '2006-02-02', '0819000016', 'putri@siswa.id', 'Surabaya'),
	(20017, 'XII', 'Rama', 'L', 'Surabaya', '2006-03-03', '0819000017', 'rama@siswa.id', 'Surabaya'),
	(20018, 'XII', 'Salsa', 'P', 'Surabaya', '2006-04-04', '0819000018', 'salsa@siswa.id', 'Surabaya'),
	(20019, 'XII', 'Tomi', 'L', 'Surabaya', '2006-05-05', '0819000019', 'tomi@siswa.id', 'Surabaya'),
	(20020, 'XII', 'Ulya', 'P', 'Surabaya', '2006-06-06', '0819000020', 'ulya@siswa.id', 'Surabaya');

-- Dumping structure for procedure db-sinida.sp_catat_absensi
DROP PROCEDURE IF EXISTS `sp_catat_absensi`;
DELIMITER //
CREATE PROCEDURE `sp_catat_absensi`(IN `p_nis` INT, IN `p_nuptk` INT, IN `p_kode_mapel` VARCHAR(10), IN `p_id_kelas` VARCHAR(10), IN `p_status` VARCHAR(1), IN `p_keterangan` TEXT)
BEGIN
INSERT INTO absensi
(NIS, NUPTK, KODE_MAPEL, ID_KELAS, TGL_ABSEN, STATUS, KETERANGAN)
VALUES
(p_nis, p_nuptk, p_kode_mapel, p_id_kelas, CURDATE(), p_status, p_keterangan);
END//
DELIMITER ;

-- Dumping structure for procedure db-sinida.sp_input_nilai
DROP PROCEDURE IF EXISTS `sp_input_nilai`;
DELIMITER //
CREATE PROCEDURE `sp_input_nilai`(IN `p_nis` INT, IN `p_kode_mapel` VARCHAR(10), IN `p_nuptk` INT, IN `p_semester` VARCHAR(20), IN `p_tugas` DECIMAL(5,0), IN `p_pts` DECIMAL(5,0), IN `p_pas` DECIMAL(5,0))
BEGIN
INSERT INTO penilaian
(NIS, KODE_MAPEL, NUPTK, SEMESTER, NILAI_TUGAS, NILAI_PTS, NILAI_PAS, TGL_INPUT)
VALUES
(p_nis, p_kode_mapel, p_nuptk, p_semester, p_tugas, p_pts, p_pas, CURDATE())
ON DUPLICATE KEY UPDATE
NILAI_TUGAS = p_tugas,
NILAI_PTS = p_pts,
NILAI_PAS = p_pas,
TGL_INPUT = CURDATE();
END//
DELIMITER ;

-- Dumping structure for procedure db-sinida.sp_naik_kelas
DROP PROCEDURE IF EXISTS `sp_naik_kelas`;
DELIMITER //
CREATE PROCEDURE `sp_naik_kelas`(IN `p_nis` INT, IN `p_kelas_baru` VARCHAR(10))
BEGIN
UPDATE siswa
SET ID_KELAS = p_kelas_baru
WHERE NIS = p_nis;
INSERT INTO log_aktivitas
(JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES
('UPDATE', 'SISWA', CONCAT('Siswa NIS ', p_nis, ' naik ke kelas ', p_kelas_baru));
END//
DELIMITER ;

-- Dumping structure for table db-sinida.user
DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NIS` int DEFAULT NULL,
  `NUPTK` int DEFAULT NULL,
  `EMAIL` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PASSSWORD` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ROLE` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ID_REF` bigint DEFAULT NULL,
  `NAMA_USR` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `USERNAME` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `FK_AKUN` (`NIS`),
  KEY `FK_AKUN2` (`NUPTK`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db-sinida.user: ~2 rows (approximately)
DELETE FROM `user`;
INSERT INTO `user` (`ID`, `NIS`, `NUPTK`, `EMAIL`, `PASSSWORD`, `ROLE`, `ID_REF`, `NAMA_USR`, `USERNAME`) VALUES
	(1, NULL, NULL, 'admin@sinida.local', '$2y$12$/0A.7vWEMS785aO20H50Ne95k4SDd2sMtqLwFv4mPDXcPTx9zcF5C', 'ADMIN', NULL, 'Administrator', 'admin'),
	(2, NULL, 10001, 'ahmad@guru.id', '$2y$12$aoWriNZJKA4TjGAm0eoaBOdEKziPfpX0tkL/C1jYLBiNNCooQaBBS', 'GURU', NULL, 'Ahmad Fauzi', 'ahmad'),
	(3, 20001, NULL, 'andi@siswa.id', '$2y$12$N6Nrgfh/jU3Dh.GUfdZG3.8zLkA16/QMie0r3XSVvBZBsOzT9KID2', 'SISWA', NULL, 'Andi Saputra', 'andi');

-- Dumping structure for table db-sinida.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db-sinida.users: ~0 rows (approximately)
DELETE FROM `users`;

-- Dumping structure for table db-sinida.v_jadwal_lengkap
DROP TABLE IF EXISTS `v_jadwal_lengkap`;
CREATE TABLE IF NOT EXISTS `v_jadwal_lengkap` (
  `HARI` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JAM_MULAI` time DEFAULT NULL,
  `JAM_SELESAI` time DEFAULT NULL,
  `NAMA_KELAS` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_MAPEL` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_GURU` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-sinida.v_jadwal_lengkap: ~0 rows (approximately)
DELETE FROM `v_jadwal_lengkap`;

-- Dumping structure for table db-sinida.v_rekap_absensi
DROP TABLE IF EXISTS `v_rekap_absensi`;
CREATE TABLE IF NOT EXISTS `v_rekap_absensi` (
  `NIS` int NOT NULL,
  `NAMA_SISWA` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_KELAS` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Total_Hadir` bigint NOT NULL DEFAULT '0',
  `Total_Sakit` bigint NOT NULL DEFAULT '0',
  `Total_Izin` bigint NOT NULL DEFAULT '0',
  `Total_Alpa` bigint NOT NULL DEFAULT '0',
  `Total_Pertemuan` bigint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-sinida.v_rekap_absensi: ~0 rows (approximately)
DELETE FROM `v_rekap_absensi`;

-- Dumping structure for table db-sinida.v_rekap_nilai
DROP TABLE IF EXISTS `v_rekap_nilai`;
CREATE TABLE IF NOT EXISTS `v_rekap_nilai` (
  `NIS` int NOT NULL,
  `NAMA_SISWA` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_KELAS` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_MAPEL` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pengajar` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SEMESTER` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TAHUN_AJARAN` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '2023/2024',
  `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
  `NILAI_PTS` decimal(5,0) DEFAULT NULL,
  `NILAI_PAS` decimal(5,0) DEFAULT NULL,
  `NILAI_AKHIR` decimal(9,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-sinida.v_rekap_nilai: ~0 rows (approximately)
DELETE FROM `v_rekap_nilai`;

-- Dumping structure for table db-sinida.v_siswa_detail
DROP TABLE IF EXISTS `v_siswa_detail`;
CREATE TABLE IF NOT EXISTS `v_siswa_detail` (
  `NIS` int NOT NULL,
  `NAMA_SISWA` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `JK` varchar(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NAMA_KELAS` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NO_HP` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `EMAIL` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-sinida.v_siswa_detail: ~0 rows (approximately)
DELETE FROM `v_siswa_detail`;

-- Dumping structure for table db-sinida.v_transkrip_nilai
DROP TABLE IF EXISTS `v_transkrip_nilai`;
CREATE TABLE IF NOT EXISTS `v_transkrip_nilai` (
  `SEMESTER` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NIS` int NOT NULL,
  `NAMA_SISWA` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `KODE_MAPEL` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `NAMA_MAPEL` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pengajar` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
  `NILAI_PTS` decimal(5,0) DEFAULT NULL,
  `NILAI_PAS` decimal(5,0) DEFAULT NULL,
  `NILAI_AKHIR` decimal(9,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db-sinida.v_transkrip_nilai: ~0 rows (approximately)
DELETE FROM `v_transkrip_nilai`;

-- Dumping structure for trigger db-sinida.tg_absen_delete
DROP TRIGGER IF EXISTS `tg_absen_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_absen_delete` AFTER DELETE ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'ABSENSI', 'Terjadi penghapusan data absensi');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_absen_insert
DROP TRIGGER IF EXISTS `tg_absen_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_absen_insert` AFTER INSERT ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_absen_update
DROP TRIGGER IF EXISTS `tg_absen_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_absen_update` AFTER UPDATE ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_aman_hapus_mapel
DROP TRIGGER IF EXISTS `tg_aman_hapus_mapel`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_aman_hapus_mapel` BEFORE DELETE ON `matapelajaran` FOR EACH ROW BEGIN
IF EXISTS (
SELECT 1 FROM jadwal_mapel
WHERE KODE_MAPEL = OLD.KODE_MAPEL
) THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'DILARANG: Mapel ini masih ada di Jadwal Aktif!';
END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_cek_jadwal_bentrok
DROP TRIGGER IF EXISTS `tg_cek_jadwal_bentrok`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_cek_jadwal_bentrok` BEFORE INSERT ON `jadwal_mapel` FOR EACH ROW BEGIN
IF EXISTS (
SELECT 1 FROM jadwal_mapel
WHERE NUPTK = NEW.NUPTK
AND HARI = NEW.HARI
AND (
(NEW.JAM_MULAI BETWEEN JAM_MULAI AND JAM_SELESAI)
OR (NEW.JAM_SELESAI BETWEEN JAM_MULAI AND JAM_SELESAI)
)
) THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'GAGAL: Guru ini sudah mengajar di jam tersebut!';
END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_format_nama_siswa
DROP TRIGGER IF EXISTS `tg_format_nama_siswa`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_format_nama_siswa` BEFORE INSERT ON `siswa` FOR EACH ROW BEGIN
SET NEW.NAMA_SISWA = UPPER(NEW.NAMA_SISWA);
SET NEW.TEMPAT_LAHIR = UPPER(NEW.TEMPAT_LAHIR);
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_guru_delete
DROP TRIGGER IF EXISTS `tg_guru_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_guru_delete` AFTER DELETE ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'GURU', 'Terjadi penghapusan data guru');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_guru_insert
DROP TRIGGER IF EXISTS `tg_guru_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_guru_insert` AFTER INSERT ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'GURU', 'Terjadi penambahan data guru baru');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_guru_update
DROP TRIGGER IF EXISTS `tg_guru_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_guru_update` AFTER UPDATE ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'GURU', 'Terjadi perubahan data guru');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_jadwal_delete
DROP TRIGGER IF EXISTS `tg_jadwal_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_jadwal_delete` AFTER DELETE ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_jadwal_insert
DROP TRIGGER IF EXISTS `tg_jadwal_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_jadwal_insert` AFTER INSERT ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_jadwal_update
DROP TRIGGER IF EXISTS `tg_jadwal_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_jadwal_update` AFTER UPDATE ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'JADWAL', 'Terjadi perubahan jadwal pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_kelas_delete
DROP TRIGGER IF EXISTS `tg_kelas_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_kelas_delete` AFTER DELETE ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'KELAS', 'Terjadi penghapusan data kelas');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_kelas_insert
DROP TRIGGER IF EXISTS `tg_kelas_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_kelas_insert` AFTER INSERT ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'KELAS', 'Terjadi penambahan data kelas');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_kelas_update
DROP TRIGGER IF EXISTS `tg_kelas_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_kelas_update` AFTER UPDATE ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'KELAS', 'Terjadi perubahan data kelas');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_mapel_delete
DROP TRIGGER IF EXISTS `tg_mapel_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_mapel_delete` AFTER DELETE ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'MAPEL', 'Terjadi penghapusan mata pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_mapel_insert
DROP TRIGGER IF EXISTS `tg_mapel_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_mapel_insert` AFTER INSERT ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'MAPEL', 'Terjadi penambahan mata pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_mapel_update
DROP TRIGGER IF EXISTS `tg_mapel_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_mapel_update` AFTER UPDATE ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'MAPEL', 'Terjadi perubahan mata pelajaran');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_nilai_delete
DROP TRIGGER IF EXISTS `tg_nilai_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_nilai_delete` AFTER DELETE ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_nilai_insert
DROP TRIGGER IF EXISTS `tg_nilai_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_nilai_insert` AFTER INSERT ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_nilai_update
DROP TRIGGER IF EXISTS `tg_nilai_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_nilai_update` AFTER UPDATE ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_siswa_delete
DROP TRIGGER IF EXISTS `tg_siswa_delete`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_siswa_delete` AFTER DELETE ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'SISWA', 'Terjadi penghapusan data siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_siswa_insert
DROP TRIGGER IF EXISTS `tg_siswa_insert`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_siswa_insert` AFTER INSERT ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'SISWA', 'Terjadi penambahan data siswa baru');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db-sinida.tg_siswa_update
DROP TRIGGER IF EXISTS `tg_siswa_update`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `tg_siswa_update` AFTER UPDATE ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'SISWA', 'Terjadi perubahan data siswa');
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
