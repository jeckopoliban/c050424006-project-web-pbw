-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 10:02 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db-sinida`
--
CREATE DATABASE IF NOT EXISTS `db-sinida` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db-sinida`;

SET FOREIGN_KEY_CHECKS=0;

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `sp_catat_absensi`$$
CREATE PROCEDURE `sp_catat_absensi` (IN `p_nis` INT, IN `p_nuptk` INT, IN `p_kode_mapel` VARCHAR(10), IN `p_id_kelas` VARCHAR(10), IN `p_status` VARCHAR(1), IN `p_keterangan` TEXT)   BEGIN
INSERT INTO absensi
(NIS, NUPTK, KODE_MAPEL, ID_KELAS, TGL_ABSEN, STATUS, KETERANGAN)
VALUES
(p_nis, p_nuptk, p_kode_mapel, p_id_kelas, CURDATE(), p_status, p_keterangan);
END$$

DROP PROCEDURE IF EXISTS `sp_input_nilai`$$
CREATE PROCEDURE `sp_input_nilai` (IN `p_nis` INT, IN `p_kode_mapel` VARCHAR(10), IN `p_nuptk` INT, IN `p_semester` VARCHAR(20), IN `p_tugas` DECIMAL(5,0), IN `p_pts` DECIMAL(5,0), IN `p_pas` DECIMAL(5,0))   BEGIN
INSERT INTO penilaian
(NIS, KODE_MAPEL, NUPTK, SEMESTER, NILAI_TUGAS, NILAI_PTS, NILAI_PAS, TGL_INPUT)
VALUES
(p_nis, p_kode_mapel, p_nuptk, p_semester, p_tugas, p_pts, p_pas, CURDATE())
ON DUPLICATE KEY UPDATE
NILAI_TUGAS = p_tugas,
NILAI_PTS = p_pts,
NILAI_PAS = p_pas,
TGL_INPUT = CURDATE();
END$$

DROP PROCEDURE IF EXISTS `sp_naik_kelas`$$
CREATE PROCEDURE `sp_naik_kelas` (IN `p_nis` INT, IN `p_kelas_baru` VARCHAR(10))   BEGIN
UPDATE siswa
SET ID_KELAS = p_kelas_baru
WHERE NIS = p_nis;

INSERT INTO log_aktivitas
(JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES
('UPDATE', 'SISWA', CONCAT('Siswa NIS ', p_nis, ' naik ke kelas ', p_kelas_baru));
END$$

--
-- Functions
--
DROP FUNCTION IF EXISTS `f_cek_ketuntasan`$$
CREATE FUNCTION `f_cek_ketuntasan` (`nilai_akhir` INT) RETURNS VARCHAR(20) CHARSET utf8mb4 COLLATE utf8mb4_general_ci DETERMINISTIC BEGIN
DECLARE status VARCHAR(20);
DECLARE kkm_standar INT DEFAULT 75;

IF nilai_akhir >= kkm_standar THEN
SET status = 'TUNTAS';
ELSE
SET status = 'REMEDIAL';
END IF;

RETURN status;
END$$

DROP FUNCTION IF EXISTS `f_get_predikat`$$
CREATE FUNCTION `f_get_predikat` (`nilai_akhir` INT) RETURNS CHAR(1) CHARSET utf8mb4 COLLATE utf8mb4_general_ci DETERMINISTIC BEGIN
DECLARE huruf CHAR(1);

IF nilai_akhir >= 90 THEN SET huruf = 'A';
ELSEIF nilai_akhir >= 80 THEN SET huruf = 'B';
ELSEIF nilai_akhir >= 75 THEN SET huruf = 'C';
ELSEIF nilai_akhir >= 60 THEN SET huruf = 'D';
ELSE SET huruf = 'E';
END IF;

RETURN huruf;
END$$

DROP FUNCTION IF EXISTS `f_label_kehadiran`$$
CREATE FUNCTION `f_label_kehadiran` (`jum_hadir` INT, `jum_pertemuan` INT) RETURNS VARCHAR(20) CHARSET utf8mb4 COLLATE utf8mb4_general_ci DETERMINISTIC BEGIN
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
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `absensi`;
CREATE TABLE `absensi` (
  `ID_ABSEN` int(11) NOT NULL,
  `NIS` int(11) DEFAULT NULL,
  `NUPTK` int(11) DEFAULT NULL,
  `KODE_MAPEL` varchar(10) DEFAULT NULL,
  `ID_KELAS` varchar(10) DEFAULT NULL,
  `TGL_ABSEN` date DEFAULT NULL,
  `SESI` varchar(20) DEFAULT NULL,
  `STATUS` varchar(1) DEFAULT NULL,
  `KETERANGAN` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `absensi`:
--   `KODE_MAPEL`
--       `matapelajaran` -> `KODE_MAPEL`
--   `ID_KELAS`
--       `kelas` -> `ID_KELAS`
--   `NUPTK`
--       `guru` -> `NUPTK`
--   `NIS`
--       `siswa` -> `NIS`
--

--
-- Dumping data for table `absensi`
--

INSERT IGNORE INTO `absensi` (`ID_ABSEN`, `NIS`, `NUPTK`, `KODE_MAPEL`, `ID_KELAS`, `TGL_ABSEN`, `SESI`, `STATUS`, `KETERANGAN`) VALUES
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
(24, 20001, 10002, 'AGM', 'X', '2025-12-23', NULL, 'I', 'Check-up kesehatan');

--
-- Triggers `absensi`
--
DROP TRIGGER IF EXISTS `tg_absen_delete`;
DELIMITER $$
CREATE TRIGGER `tg_absen_delete` AFTER DELETE ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'ABSENSI', 'Terjadi penghapusan data absensi');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_absen_insert`;
DELIMITER $$
CREATE TRIGGER `tg_absen_insert` AFTER INSERT ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'ABSENSI', 'Terjadi pencatatan absensi siswa');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_absen_update`;
DELIMITER $$
CREATE TRIGGER `tg_absen_update` AFTER UPDATE ON `absensi` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'ABSENSI', 'Terjadi perubahan data absensi');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `guru`;
CREATE TABLE `guru` (
  `NUPTK` int(11) NOT NULL,
  `NAMA_GURU` varchar(50) DEFAULT NULL,
  `JK` varchar(1) DEFAULT NULL,
  `TEMPAT_LAHIR` varchar(30) DEFAULT NULL,
  `TGL_LAHIR` date DEFAULT NULL,
  `NO_HP` varchar(15) DEFAULT NULL,
  `EMAIL` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `guru`:
--

--
-- Dumping data for table `guru`
--

INSERT IGNORE INTO `guru` (`NUPTK`, `NAMA_GURU`, `JK`, `TEMPAT_LAHIR`, `TGL_LAHIR`, `NO_HP`, `EMAIL`) VALUES
(10001, 'Ahmad Fauzi', 'L', 'Bandung', '1985-01-10', '0811111111', 'ahmad@guru.id'),
(10002, 'Siti Aminah', 'P', 'Jakarta', '1987-03-12', '0822222222', 'siti@guru.id'),
(10003, 'Budi Santoso', 'L', 'Semarang', '1984-05-20', '0833333333', 'budi@guru.id'),
(10004, 'Nur Hasanah', 'P', 'Yogyakarta', '1990-08-15', '0844444444', 'nur@guru.id'),
(10005, 'Rizki Pratama', 'L', 'Surabaya', '1988-11-25', '0855555555', 'rizki@guru.id');

--
-- Triggers `guru`
--
DROP TRIGGER IF EXISTS `tg_guru_delete`;
DELIMITER $$
CREATE TRIGGER `tg_guru_delete` AFTER DELETE ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'GURU', 'Terjadi penghapusan data guru');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_guru_insert`;
DELIMITER $$
CREATE TRIGGER `tg_guru_insert` AFTER INSERT ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'GURU', 'Terjadi penambahan data guru baru');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_guru_update`;
DELIMITER $$
CREATE TRIGGER `tg_guru_update` AFTER UPDATE ON `guru` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'GURU', 'Terjadi perubahan data guru');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_mapel`
--
-- Creation: Dec 22, 2025 at 11:18 PM
--

DROP TABLE IF EXISTS `jadwal_mapel`;
CREATE TABLE `jadwal_mapel` (
  `ID_JADWAL` varchar(10) NOT NULL,
  `NUPTK` int(11) DEFAULT NULL,
  `KODE_MAPEL` varchar(10) DEFAULT NULL,
  `ID_KELAS` varchar(10) DEFAULT NULL,
  `TAHUN_AJARAN` varchar(9) NOT NULL DEFAULT '2023/2024',
  `HARI` varchar(6) DEFAULT NULL,
  `JAM_MULAI` time DEFAULT NULL,
  `JAM_SELESAI` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `jadwal_mapel`:
--   `KODE_MAPEL`
--       `matapelajaran` -> `KODE_MAPEL`
--   `ID_KELAS`
--       `kelas` -> `ID_KELAS`
--   `NUPTK`
--       `guru` -> `NUPTK`
--

--
-- Dumping data for table `jadwal_mapel`
--

INSERT IGNORE INTO `jadwal_mapel` (`ID_JADWAL`, `NUPTK`, `KODE_MAPEL`, `ID_KELAS`, `TAHUN_AJARAN`, `HARI`, `JAM_MULAI`, `JAM_SELESAI`) VALUES
('J001', 10001, 'MTK', 'X', '2023/2024', 'Senin', '07:00:00', '08:30:00'),
('J002', 10002, 'BIG', 'XI', '2023/2024', 'Selasa', '08:30:00', '10:00:00'),
('J003', 10003, 'BIND', 'XII', '2023/2024', 'Rabu', '07:00:00', '08:30:00'),
('J004', 10004, 'AGM', 'X', '2023/2024', 'Kamis', '10:00:00', '11:30:00');

--
-- Triggers `jadwal_mapel`
--
DROP TRIGGER IF EXISTS `tg_cek_jadwal_bentrok`;
DELIMITER $$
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
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_jadwal_delete`;
DELIMITER $$
CREATE TRIGGER `tg_jadwal_delete` AFTER DELETE ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'JADWAL', 'Terjadi penghapusan jadwal pelajaran');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_jadwal_insert`;
DELIMITER $$
CREATE TRIGGER `tg_jadwal_insert` AFTER INSERT ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'JADWAL', 'Terjadi penambahan jadwal pelajaran');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_jadwal_update`;
DELIMITER $$
CREATE TRIGGER `tg_jadwal_update` AFTER UPDATE ON `jadwal_mapel` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'JADWAL', 'Terjadi perubahan jadwal pelajaran');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `kelas`;
CREATE TABLE `kelas` (
  `ID_KELAS` varchar(10) NOT NULL,
  `NAMA_KELAS` varchar(35) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `kelas`:
--

--
-- Dumping data for table `kelas`
--

INSERT IGNORE INTO `kelas` (`ID_KELAS`, `NAMA_KELAS`) VALUES
('X', 'Kelas X'),
('XI', 'Kelas XI'),
('XII', 'Kelas XII');

--
-- Triggers `kelas`
--
DROP TRIGGER IF EXISTS `tg_kelas_delete`;
DELIMITER $$
CREATE TRIGGER `tg_kelas_delete` AFTER DELETE ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'KELAS', 'Terjadi penghapusan data kelas');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_kelas_insert`;
DELIMITER $$
CREATE TRIGGER `tg_kelas_insert` AFTER INSERT ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'KELAS', 'Terjadi penambahan data kelas');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_kelas_update`;
DELIMITER $$
CREATE TRIGGER `tg_kelas_update` AFTER UPDATE ON `kelas` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'KELAS', 'Terjadi perubahan data kelas');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--
-- Creation: Dec 23, 2025 at 07:40 AM
--

DROP TABLE IF EXISTS `log_aktivitas`;
CREATE TABLE `log_aktivitas` (
  `ID_LOG` int(11) NOT NULL,
  `TGL_LOG` datetime DEFAULT current_timestamp(),
  `USER_ACTION` varchar(50) DEFAULT NULL,
  `JENIS_AKSI` varchar(20) DEFAULT NULL,
  `NAMA_TABEL` varchar(50) DEFAULT NULL,
  `DESKRIPSI` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `log_aktivitas`:
--

-- --------------------------------------------------------

--
-- Table structure for table `matapelajaran`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `matapelajaran`;
CREATE TABLE `matapelajaran` (
  `KODE_MAPEL` varchar(10) NOT NULL,
  `NUPTK` int(11) DEFAULT NULL,
  `NAMA_MAPEL` varchar(35) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `matapelajaran`:
--   `NUPTK`
--       `guru` -> `NUPTK`
--

--
-- Dumping data for table `matapelajaran`
--

INSERT IGNORE INTO `matapelajaran` (`KODE_MAPEL`, `NUPTK`, `NAMA_MAPEL`) VALUES
('AGM', 10004, 'Agama'),
('BIG', 10002, 'Bahasa Inggris'),
('BIND', 10003, 'Bahasa Indonesia'),
('MTK', 10001, 'Matematika');

--
-- Triggers `matapelajaran`
--
DROP TRIGGER IF EXISTS `tg_aman_hapus_mapel`;
DELIMITER $$
CREATE TRIGGER `tg_aman_hapus_mapel` BEFORE DELETE ON `matapelajaran` FOR EACH ROW BEGIN
IF EXISTS (
SELECT 1 FROM jadwal_mapel
WHERE KODE_MAPEL = OLD.KODE_MAPEL
) THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'DILARANG: Mapel ini masih ada di Jadwal Aktif!';
END IF;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_mapel_delete`;
DELIMITER $$
CREATE TRIGGER `tg_mapel_delete` AFTER DELETE ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'MAPEL', 'Terjadi penghapusan mata pelajaran');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_mapel_insert`;
DELIMITER $$
CREATE TRIGGER `tg_mapel_insert` AFTER INSERT ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'MAPEL', 'Terjadi penambahan mata pelajaran');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_mapel_update`;
DELIMITER $$
CREATE TRIGGER `tg_mapel_update` AFTER UPDATE ON `matapelajaran` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'MAPEL', 'Terjadi perubahan mata pelajaran');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--
-- Creation: Dec 22, 2025 at 11:18 PM
--

DROP TABLE IF EXISTS `penilaian`;
CREATE TABLE `penilaian` (
  `KODE_MAPEL` varchar(10) NOT NULL,
  `NIS` int(11) NOT NULL,
  `NUPTK` int(11) DEFAULT NULL,
  `SEMESTER` varchar(8) DEFAULT NULL,
  `TAHUN_AJARAN` varchar(9) NOT NULL DEFAULT '2023/2024',
  `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
  `NILAI_PTS` decimal(5,0) DEFAULT NULL,
  `NILAI_PAS` decimal(5,0) DEFAULT NULL,
  `TGL_INPUT` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `penilaian`:
--   `NUPTK`
--       `guru` -> `NUPTK`
--   `KODE_MAPEL`
--       `matapelajaran` -> `KODE_MAPEL`
--   `NIS`
--       `siswa` -> `NIS`
--

--
-- Dumping data for table `penilaian`
--

INSERT IGNORE INTO `penilaian` (`KODE_MAPEL`, `NIS`, `NUPTK`, `SEMESTER`, `TAHUN_AJARAN`, `NILAI_TUGAS`, `NILAI_PTS`, `NILAI_PAS`, `TGL_INPUT`) VALUES
('MTK', 20001, 10001, 'Ganjil', '2023/2024', 80, 85, 90, '2025-01-10'),
('BIG', 20002, 10002, 'Ganjil', '2023/2024', 85, 80, 90, '2025-12-23');

--
-- Triggers `penilaian`
--
DROP TRIGGER IF EXISTS `tg_nilai_delete`;
DELIMITER $$
CREATE TRIGGER `tg_nilai_delete` AFTER DELETE ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'PENILAIAN', 'Terjadi penghapusan data nilai siswa');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_nilai_insert`;
DELIMITER $$
CREATE TRIGGER `tg_nilai_insert` AFTER INSERT ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'PENILAIAN', 'Terjadi input data nilai siswa');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_nilai_update`;
DELIMITER $$
CREATE TRIGGER `tg_nilai_update` AFTER UPDATE ON `penilaian` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'PENILAIAN', 'Terjadi perubahan data nilai siswa');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `siswa`;
CREATE TABLE `siswa` (
  `NIS` int(11) NOT NULL,
  `ID_KELAS` varchar(10) DEFAULT NULL,
  `NAMA_SISWA` varchar(50) DEFAULT NULL,
  `JK` varchar(1) DEFAULT NULL,
  `TEMPAT_LAHIR` varchar(30) DEFAULT NULL,
  `TGL_LAHIR` date DEFAULT NULL,
  `NO_HP` varchar(15) DEFAULT NULL,
  `EMAIL` varchar(50) DEFAULT NULL,
  `ALAMAT` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `siswa`:
--   `ID_KELAS`
--       `kelas` -> `ID_KELAS`
--

--
-- Dumping data for table `siswa`
--

INSERT IGNORE INTO `siswa` (`NIS`, `ID_KELAS`, `NAMA_SISWA`, `JK`, `TEMPAT_LAHIR`, `TGL_LAHIR`, `NO_HP`, `EMAIL`, `ALAMAT`) VALUES
(9999, 'XI', 'SORAYA KHAIRUNNISA', 'P', 'KOTA BARU', '2008-01-01', NULL, NULL, 'Jl. Merdeka'),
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

--
-- Triggers `siswa`
--
DROP TRIGGER IF EXISTS `tg_format_nama_siswa`;
DELIMITER $$
CREATE TRIGGER `tg_format_nama_siswa` BEFORE INSERT ON `siswa` FOR EACH ROW BEGIN
SET NEW.NAMA_SISWA = UPPER(NEW.NAMA_SISWA);
SET NEW.TEMPAT_LAHIR = UPPER(NEW.TEMPAT_LAHIR);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_siswa_delete`;
DELIMITER $$
CREATE TRIGGER `tg_siswa_delete` AFTER DELETE ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('DELETE', 'SISWA', 'Terjadi penghapusan data siswa');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_siswa_insert`;
DELIMITER $$
CREATE TRIGGER `tg_siswa_insert` AFTER INSERT ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('INSERT', 'SISWA', 'Terjadi penambahan data siswa baru');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `tg_siswa_update`;
DELIMITER $$
CREATE TRIGGER `tg_siswa_update` AFTER UPDATE ON `siswa` FOR EACH ROW BEGIN
INSERT INTO log_aktivitas (JENIS_AKSI, NAMA_TABEL, DESKRIPSI)
VALUES ('UPDATE', 'SISWA', 'Terjadi perubahan data siswa');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--
-- Creation: Dec 22, 2025 at 02:31 AM
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `NIS` int(11) DEFAULT NULL,
  `NUPTK` int(11) DEFAULT NULL,
  `EMAIL` varchar(50) DEFAULT NULL,
  `PASSSWORD` varchar(50) DEFAULT NULL,
  `ROLE` varchar(10) DEFAULT NULL,
  `ID_REF` bigint(20) DEFAULT NULL,
  `NAMA_USR` varchar(50) DEFAULT NULL,
  `USERNAME` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `user`:
--   `NIS`
--       `siswa` -> `NIS`
--   `NUPTK`
--       `guru` -> `NUPTK`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_jadwal_lengkap`
-- (See below for the actual view)
--
DROP TABLE IF EXISTS `v_jadwal_lengkap`;
CREATE TABLE `v_jadwal_lengkap` (
`HARI` varchar(6)
,`JAM_MULAI` time
,`JAM_SELESAI` time
,`NAMA_KELAS` varchar(35)
,`NAMA_MAPEL` varchar(35)
,`NAMA_GURU` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_rekap_absensi`
-- (See below for the actual view)
--
DROP TABLE IF EXISTS `v_rekap_absensi`;
CREATE TABLE `v_rekap_absensi` (
`NIS` int(11)
,`NAMA_SISWA` varchar(50)
,`NAMA_KELAS` varchar(35)
,`Total_Hadir` bigint(21)
,`Total_Sakit` bigint(21)
,`Total_Izin` bigint(21)
,`Total_Alpa` bigint(21)
,`Total_Pertemuan` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_rekap_nilai`
-- (See below for the actual view)
--
DROP TABLE IF EXISTS `v_rekap_nilai`;
CREATE TABLE `v_rekap_nilai` (
`NIS` int(11)
,`NAMA_SISWA` varchar(50)
,`NAMA_KELAS` varchar(35)
,`NAMA_MAPEL` varchar(35)
,`Pengajar` varchar(50)
,`SEMESTER` varchar(8)
,`TAHUN_AJARAN` varchar(9)
,`NILAI_TUGAS` decimal(5,0)
,`NILAI_PTS` decimal(5,0)
,`NILAI_PAS` decimal(5,0)
,`NILAI_AKHIR` decimal(9,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_siswa_detail`
-- (See below for the actual view)
--
DROP TABLE IF EXISTS `v_siswa_detail`;
CREATE TABLE `v_siswa_detail` (
`NIS` int(11)
,`NAMA_SISWA` varchar(50)
,`JK` varchar(1)
,`NAMA_KELAS` varchar(35)
,`NO_HP` varchar(15)
,`EMAIL` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_transkrip_nilai`
-- (See below for the actual view)
--
DROP TABLE IF EXISTS `v_transkrip_nilai`;
CREATE TABLE `v_transkrip_nilai` (
`SEMESTER` varchar(8)
,`NIS` int(11)
,`NAMA_SISWA` varchar(50)
,`KODE_MAPEL` varchar(10)
,`NAMA_MAPEL` varchar(35)
,`Pengajar` varchar(50)
,`NILAI_TUGAS` decimal(5,0)
,`NILAI_PTS` decimal(5,0)
,`NILAI_PAS` decimal(5,0)
,`NILAI_AKHIR` decimal(9,1)
);

-- --------------------------------------------------------

--
-- Structure for view `v_jadwal_lengkap` exported as a table
--
DROP TABLE IF EXISTS `v_jadwal_lengkap`;
CREATE TABLE`v_jadwal_lengkap`(
    `HARI` varchar(6) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `JAM_MULAI` time DEFAULT NULL,
    `JAM_SELESAI` time DEFAULT NULL,
    `NAMA_KELAS` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_MAPEL` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_GURU` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
);

-- --------------------------------------------------------

--
-- Structure for view `v_rekap_absensi` exported as a table
--
DROP TABLE IF EXISTS `v_rekap_absensi`;
CREATE TABLE`v_rekap_absensi`(
    `NIS` int(11) NOT NULL,
    `NAMA_SISWA` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_KELAS` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `Total_Hadir` bigint(21) NOT NULL DEFAULT '0',
    `Total_Sakit` bigint(21) NOT NULL DEFAULT '0',
    `Total_Izin` bigint(21) NOT NULL DEFAULT '0',
    `Total_Alpa` bigint(21) NOT NULL DEFAULT '0',
    `Total_Pertemuan` bigint(21) NOT NULL DEFAULT '0'
);

-- --------------------------------------------------------

--
-- Structure for view `v_rekap_nilai` exported as a table
--
DROP TABLE IF EXISTS `v_rekap_nilai`;
CREATE TABLE`v_rekap_nilai`(
    `NIS` int(11) NOT NULL,
    `NAMA_SISWA` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_KELAS` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_MAPEL` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `Pengajar` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `SEMESTER` varchar(8) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `TAHUN_AJARAN` varchar(9) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '2023/2024',
    `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
    `NILAI_PTS` decimal(5,0) DEFAULT NULL,
    `NILAI_PAS` decimal(5,0) DEFAULT NULL,
    `NILAI_AKHIR` decimal(9,0) DEFAULT NULL
);

-- --------------------------------------------------------

--
-- Structure for view `v_siswa_detail` exported as a table
--
DROP TABLE IF EXISTS `v_siswa_detail`;
CREATE TABLE`v_siswa_detail`(
    `NIS` int(11) NOT NULL,
    `NAMA_SISWA` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `JK` varchar(1) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NAMA_KELAS` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NO_HP` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `EMAIL` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
);

-- --------------------------------------------------------

--
-- Structure for view `v_transkrip_nilai` exported as a table
--
DROP TABLE IF EXISTS `v_transkrip_nilai`;
CREATE TABLE`v_transkrip_nilai`(
    `SEMESTER` varchar(8) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NIS` int(11) NOT NULL,
    `NAMA_SISWA` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `KODE_MAPEL` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
    `NAMA_MAPEL` varchar(35) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `Pengajar` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `NILAI_TUGAS` decimal(5,0) DEFAULT NULL,
    `NILAI_PTS` decimal(5,0) DEFAULT NULL,
    `NILAI_PAS` decimal(5,0) DEFAULT NULL,
    `NILAI_AKHIR` decimal(9,1) DEFAULT NULL
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`ID_ABSEN`),
  ADD KEY `FK_DIBUKA` (`KODE_MAPEL`),
  ADD KEY `FK_DILAKSANAKAN` (`ID_KELAS`),
  ADD KEY `FK_MENCATAT` (`NUPTK`),
  ADD KEY `FK_TERDATA` (`NIS`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`NUPTK`);

--
-- Indexes for table `jadwal_mapel`
--
ALTER TABLE `jadwal_mapel`
  ADD PRIMARY KEY (`ID_JADWAL`),
  ADD KEY `FK_MENENTUKAN` (`KODE_MAPEL`),
  ADD KEY `FK_MENETAPKAN` (`ID_KELAS`),
  ADD KEY `FK_MENUGASKAN` (`NUPTK`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`ID_KELAS`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`ID_LOG`);

--
-- Indexes for table `matapelajaran`
--
ALTER TABLE `matapelajaran`
  ADD PRIMARY KEY (`KODE_MAPEL`),
  ADD KEY `FK_MENGAMPU` (`NUPTK`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD KEY `FK_MENGINPUT` (`NUPTK`),
  ADD KEY `FK_PENILAIAN` (`KODE_MAPEL`),
  ADD KEY `FK_PENILAIAN2` (`NIS`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`NIS`),
  ADD KEY `FK_TERDAFTAR` (`ID_KELAS`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FK_AKUN` (`NIS`),
  ADD KEY `FK_AKUN2` (`NUPTK`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `ID_ABSEN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `ID_LOG` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;



--
-- Metadata
--
-- USE `phpmyadmin`; -- skip phpMyAdmin metadata on import

--
-- Metadata for table absensi
--

--
-- Metadata for table guru
--

--
-- Metadata for table jadwal_mapel
--

--
-- Metadata for table kelas
--

--
-- Metadata for table log_aktivitas
--

--
-- Metadata for table matapelajaran
--

--
-- Metadata for table penilaian
--

--
-- Metadata for table siswa
--

--
-- Metadata for table user
--

--
-- Metadata for table v_jadwal_lengkap
--

--
-- Metadata for table v_rekap_absensi
--

--
-- Metadata for table v_rekap_nilai
--

--
-- Metadata for table v_siswa_detail
--

--
-- Metadata for table v_transkrip_nilai
--

--
-- Metadata for database db-sinida
--


DELIMITER $$
--
-- Events
--
DROP EVENT IF EXISTS `ev_bersihkan_log_tahunan`$$
CREATE EVENT `ev_bersihkan_log_tahunan` ON SCHEDULE EVERY 1 YEAR STARTS '2025-12-23 17:09:39' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
DELETE FROM log_aktivitas
WHERE TGL_LOG < DATE_SUB(NOW(), INTERVAL 1 YEAR);
END$$

DELIMITER ;
COMMIT;

SET FOREIGN_KEY_CHECKS=1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
