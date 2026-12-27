/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - cek_saldo
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`cek_saldo` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `cek_saldo`;

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`version`,`class`,`group`,`namespace`,`time`,`batch`) values 
(3,'2026-08-29-043602','App\\Database\\Migrations\\CreateInitialAccountingTables','default','App',1787982141,1);

/*Table structure for table `tbl_account` */

DROP TABLE IF EXISTS `tbl_account`;

CREATE TABLE `tbl_account` (
  `account_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `kode_akun` varchar(20) NOT NULL,
  `nama_akun` varchar(100) NOT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `kelompok_akun` tinyint(1) NOT NULL,
  `saldo_normal` enum('DEBIT','KREDIT') NOT NULL,
  `is_wallet` tinyint(1) NOT NULL DEFAULT 0,
  `jenis_wallet` enum('CASH','BANK','EWALLET') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`account_id`),
  UNIQUE KEY `room_id` (`room_id`,`kode_akun`),
  KEY `tbl_account_parent_id_foreign` (`parent_id`),
  CONSTRAINT `tbl_account_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `tbl_account` (`account_id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `tbl_account_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `tbl_room` (`room_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1170 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_account` */

insert  into `tbl_account`(`account_id`,`room_id`,`kode_akun`,`nama_akun`,`parent_id`,`kelompok_akun`,`saldo_normal`,`is_wallet`,`jenis_wallet`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(1139,47,'1-1000','Aset Lancar',NULL,1,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1140,47,'2-1000','Kewajiban / Utang',NULL,2,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1141,47,'3-1000','Ekuitas / Modal',NULL,3,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1142,47,'4-1000','Pendapatan',NULL,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1143,47,'5-1000','Beban / Pengeluaran',NULL,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1144,47,'3-9000','Modal / Saldo Awal',1141,3,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1145,47,'4-1001','Uang Saku / Kiriman',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1146,47,'4-1002','Gaji / Upah Utama',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1147,47,'4-1003','Pendapatan Sampingan / Freelance',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1148,47,'4-1004','Pendapatan Keluarga / Usaha Bersama',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1149,47,'4-1005','Hasil Penjualan / Bisnis Online',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1150,47,'4-1006','Investasi / Dividen / Bunga',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1151,47,'4-1007','Bonus / Insentif / THR',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1152,47,'4-1008','Hadiah / Cashback / Refund',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1153,47,'4-1099','Pendapatan Lain-lain',1142,4,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1154,47,'5-1001','Makan & Minum',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1155,47,'5-1002','Transportasi & Bensin',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1156,47,'5-1003','Belanja Bulanan / Rumah Tangga',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1157,47,'5-1004','Pulsa, Paket Data & Internet',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1158,47,'5-1005','Kost / Tempat Tinggal & Utilitas',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1159,47,'5-1006','Pendidikan / Kuliah',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1160,47,'5-1007','Hiburan & Gaya Hidup',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1161,47,'5-1008','Cicilan / Utang & Paylater',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1162,47,'5-1009','Kesehatan & Obat-obatan',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1163,47,'5-1010','Sedekah & Sosial',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1164,47,'5-1099','Beban Lain-lain',1143,5,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1165,47,'1-2001','Piutang',1139,1,'DEBIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1166,47,'2-1001','Hutang',1140,2,'KREDIT',0,NULL,'2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1167,47,'1-1001','Tunai',1139,1,'DEBIT',1,'CASH','2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1168,47,'1-1002','BRI',1139,1,'DEBIT',1,'BANK','2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL),
(1169,47,'1-1003','OVO',1139,1,'DEBIT',1,'EWALLET','2026-12-26 22:20:40',57,NULL,NULL,NULL,NULL);

/*Table structure for table `tbl_account_snapshot` */

DROP TABLE IF EXISTS `tbl_account_snapshot`;

CREATE TABLE `tbl_account_snapshot` (
  `snapshot_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `account_id` bigint(20) unsigned NOT NULL,
  `periode_bulan` varchar(7) NOT NULL,
  `saldo_akhir` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`snapshot_id`),
  KEY `tbl_account_snapshot_room_id_foreign` (`room_id`),
  KEY `tbl_account_snapshot_account_id_foreign` (`account_id`),
  CONSTRAINT `tbl_account_snapshot_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `tbl_account` (`account_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_account_snapshot_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `tbl_room` (`room_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_account_snapshot` */

/*Table structure for table `tbl_log` */

DROP TABLE IF EXISTS `tbl_log`;

CREATE TABLE `tbl_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `modul` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=526 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbl_log` */

insert  into `tbl_log`(`id`,`user_id`,`aktivitas`,`modul`,`ip_address`,`user_agent`,`created_at`) values 
(265,20,'Login Berhasil','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:22:26'),
(266,20,'logout','login','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:22:41'),
(267,20,'Login Berhasil','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:26:37'),
(268,20,'logout','auth','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:29:24'),
(269,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:33:12'),
(270,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:33:22'),
(271,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:34:19'),
(272,20,'logout nama:William Johnson','auth','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:35:32'),
(273,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:35:43'),
(274,20,'logout nama:William Johnson','auth','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:37:45'),
(275,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:38:24'),
(276,20,'logout nama:William Johnson','auth','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:38:27'),
(277,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:39:15'),
(278,20,'logout nama:William Johnson','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:43:42'),
(279,NULL,'Register William Jones / 08123456789 / bossasoy19@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-09-30 10:44:10'),
(280,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','2026-10-04 06:23:19'),
(281,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-22 05:57:41'),
(282,NULL,'logout nama:','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-22 06:22:08'),
(283,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-22 06:27:12'),
(284,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-31 07:37:20'),
(285,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-06 08:21:49'),
(286,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-06 20:45:26'),
(287,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-07 05:30:29'),
(288,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-07 13:27:51'),
(289,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-07 17:38:35'),
(290,20,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-08 07:37:44'),
(291,20,'logout nama:William Johnson','auth/logout','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','2026-11-08 09:48:59'),
(292,NULL,'logout nama:','auth/logout','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','2026-11-08 09:51:14'),
(293,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','2026-11-08 09:51:50'),
(294,27,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','2026-11-08 09:52:14'),
(295,27,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 20:40:20'),
(296,27,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 20:59:11'),
(297,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 20:59:57'),
(298,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo1@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:24:14'),
(299,38,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:24:28'),
(300,38,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:24:45'),
(301,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:27:59'),
(302,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:28:50'),
(303,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:29:33'),
(304,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:30:00'),
(305,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:31:23'),
(306,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:37:52'),
(307,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:39:59'),
(308,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','2026-11-11 21:40:36'),
(309,NULL,'Register Jhoni Bambang Sutejo / 08596071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:44:02'),
(310,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:44:46'),
(311,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:46:23'),
(312,49,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:47:05'),
(313,49,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:51:02'),
(314,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-11-11 21:51:23'),
(315,50,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-14 10:24:40'),
(316,NULL,'logout nama:','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-15 08:41:15'),
(317,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 08:52:58'),
(318,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:02:49'),
(319,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:05:10'),
(320,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:18:29'),
(321,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:21:36'),
(322,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:23:10'),
(323,56,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:24:31'),
(324,56,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-15 09:31:56'),
(325,NULL,'Register Jhoni Bambang Sutejo / 085296071772 / jhonibambangsutejo@gmail.com- berhasil','auth/save','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:51:00'),
(326,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-15 09:52:44'),
(327,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-15 18:28:21'),
(328,57,'Delete account #744','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-15 18:50:00'),
(329,57,'Delete account #746','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-15 18:53:43'),
(330,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 19:25:39'),
(331,57,'Delete account #777','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 20:30:09'),
(332,57,'Delete account #776','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 20:30:17'),
(333,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 22:19:49'),
(334,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 22:25:47'),
(335,57,'Delete account #808','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 23:41:03'),
(336,57,'Delete account #809','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-16 23:58:12'),
(337,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-17 00:00:57'),
(338,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 14:45:05'),
(339,57,'Delete account #790','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:31:07'),
(340,57,'Delete account #792','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:31:16'),
(341,57,'Delete account #803','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:39:24'),
(342,57,'Delete account #802','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:39:35'),
(343,57,'Delete account #801','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:40:00'),
(344,57,'Delete account #800','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:40:08'),
(345,57,'Delete account #799','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 15:40:23'),
(346,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-19 23:48:47'),
(347,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 09:36:27'),
(348,57,'Delete account #848','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 11:50:00'),
(349,57,'Delete account #849','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 12:00:41'),
(350,57,'Delete account #840','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 12:18:09'),
(351,57,'Delete account #850','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 13:49:14'),
(352,57,'Delete account #852','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-20 13:52:58'),
(353,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-21 21:27:52'),
(354,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 08:26:49'),
(355,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:30:31'),
(356,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:30:39'),
(357,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:33:58'),
(358,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:34:04'),
(359,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:34:44'),
(360,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:34:50'),
(361,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:35:00'),
(362,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 09:36:00'),
(363,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:06:08'),
(364,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:18:33'),
(365,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:19:57'),
(366,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:20:03'),
(367,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:25:40'),
(368,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Mobile Safari/537.36','2026-12-26 10:27:08'),
(369,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:46:46'),
(370,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 10:46:51'),
(371,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 11:24:12'),
(372,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 11:24:17'),
(373,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 12:06:33'),
(374,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 12:06:38'),
(375,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 14:00:31'),
(376,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 14:03:03'),
(377,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 14:19:51'),
(378,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 14:19:58'),
(379,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 16:04:17'),
(380,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 16:04:29'),
(381,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 16:26:40'),
(382,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 16:26:49'),
(383,57,'Delete account #1132','account/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 17:25:27'),
(384,57,'Delete room #44','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 19:30:50'),
(385,57,'Delete room #46','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 19:33:38'),
(386,57,'Delete room #44','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:04:38'),
(387,57,'Delete room #45','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:05:55'),
(388,57,'Delete room #46','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:06:02'),
(389,57,'Delete room #44','room/hapus_selamanya','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:39:14'),
(390,57,'Delete room #46','room/hapus_selamanya','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:45:05'),
(391,57,'Delete room #45','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:45:13'),
(392,57,'Delete room #45','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:48:51'),
(393,57,'Delete room #45','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:49:19'),
(394,57,'Delete room #45','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 21:50:23'),
(395,57,'logout nama:Jhoni Bambang Sutejo','auth/logout','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:04:12'),
(396,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:04:20'),
(397,57,'Delete room #45','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:07:08'),
(398,57,'Delete room #45','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:07:25'),
(399,57,'Delete room #45','room/hapus_selamanya','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:10:50'),
(400,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:20:51'),
(401,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:26:50'),
(402,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:30:18'),
(403,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:35:30'),
(404,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:39:11'),
(405,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:39:23'),
(406,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:46:57'),
(407,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:47:49'),
(408,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:47:58'),
(409,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:49:08'),
(410,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-26 22:49:23'),
(411,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:02:49'),
(412,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','2026-12-27 08:14:24'),
(413,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:23:06'),
(414,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:23:34'),
(415,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:33:22'),
(416,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:33:42'),
(417,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 08:34:23'),
(418,57,'Update Room Keuangan Pribadi2 berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 10:19:38'),
(419,57,'Update Room Keuangan Pribadi2 berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 10:21:55'),
(420,57,'Update Room Keuangan Pribadi2 berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 10:23:11'),
(421,57,'Update Room Keuangan Pribadi2 berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 10:24:01'),
(422,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','2026-12-27 10:49:45'),
(423,57,'Update Room Keuangan Pribadi2 berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','2026-12-27 10:50:12'),
(424,57,'Update Room Keuangan Pribadi berhasil','room/update_room','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 10:52:53'),
(425,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:30:57'),
(426,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:31:24'),
(427,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:31:33'),
(428,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:32:10'),
(429,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:33:16'),
(430,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:34:49'),
(431,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:34:55'),
(432,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:35:06'),
(433,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:35:14'),
(434,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:35:18'),
(435,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:38:25'),
(436,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 12:38:33'),
(437,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 13:10:14'),
(438,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 13:10:36'),
(439,57,'Login Berhasil, username :085296071772','auth/proccess','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:21:18'),
(440,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:21:41'),
(441,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:21:44'),
(442,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:21:47'),
(443,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:39:03'),
(444,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:38'),
(445,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:42'),
(446,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:47'),
(447,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:50'),
(448,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:53'),
(449,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:50:56'),
(450,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:07'),
(451,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:08'),
(452,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:08'),
(453,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:09'),
(454,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:09'),
(455,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:10'),
(456,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:10'),
(457,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:10'),
(458,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:11'),
(459,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:11'),
(460,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:11'),
(461,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:17'),
(462,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:51:26'),
(463,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:53:55'),
(464,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:53:56'),
(465,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:58:00'),
(466,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:58:01'),
(467,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:58:03'),
(468,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:58:20'),
(469,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 16:58:22'),
(470,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:02:57'),
(471,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:02:59'),
(472,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:03:06'),
(473,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:03:07'),
(474,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:01'),
(475,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:05'),
(476,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:08'),
(477,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:19'),
(478,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:54'),
(479,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:08:55'),
(480,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:09:04'),
(481,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:09:07'),
(482,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:09:11'),
(483,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:09:45'),
(484,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:09:49'),
(485,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:10:03'),
(486,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:14:37'),
(487,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:14:38'),
(488,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:14:58'),
(489,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:14:59'),
(490,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:15:49'),
(491,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:15:49'),
(492,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:16:20'),
(493,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:16:32'),
(494,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:16:43'),
(495,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:16:55'),
(496,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:17:07'),
(497,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:00'),
(498,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:04'),
(499,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:17'),
(500,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:23'),
(501,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:38'),
(502,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:45'),
(503,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:47'),
(504,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:20:53'),
(505,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:22:40'),
(506,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:23:09'),
(507,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:23:14'),
(508,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:23:19'),
(509,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:34:27'),
(510,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:34:31'),
(511,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:34:44'),
(512,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:45:59'),
(513,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:55:59'),
(514,57,'Perbarui Role Member Room  berhasil','room/role_update','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:56:22'),
(515,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:56:33'),
(516,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 17:56:36'),
(517,57,'Delete room #47','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:00:46'),
(518,57,'Delete room #50','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:11:31'),
(519,57,'Delete room #49','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:11:44'),
(520,57,'Delete room #51','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:14:55'),
(521,57,'Delete room #52','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:15:05'),
(522,57,'Switch Member Room  berhasil','room/switch_access','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:15:57'),
(523,57,'Delete room #53','room/member_delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:16:04'),
(524,57,'Delete room #47','room/delete','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:20:23'),
(525,57,'Delete room #47','room/restore','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-27 18:20:53');

/*Table structure for table `tbl_package` */

DROP TABLE IF EXISTS `tbl_package`;

CREATE TABLE `tbl_package` (
  `package_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(50) NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `durasi_hari` int(11) NOT NULL DEFAULT 0,
  `max_room` int(11) NOT NULL DEFAULT 1,
  `max_wallet_per_room` int(11) NOT NULL DEFAULT 3,
  `max_member_per_room` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`package_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_package` */

insert  into `tbl_package`(`package_id`,`nama_paket`,`harga`,`durasi_hari`,`max_room`,`max_wallet_per_room`,`max_member_per_room`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(1,'FREE',0.00,0,1,3,0,'2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(2,'PRO_MONTHLY',29000.00,30,5,10,5,'2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(3,'PRO_YEARLY',249000.00,365,999,999,999,'2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `tbl_permission` */

DROP TABLE IF EXISTS `tbl_permission`;

CREATE TABLE `tbl_permission` (
  `permission_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_permission` varchar(50) NOT NULL,
  `nama_permission` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `kode_permission` (`kode_permission`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_permission` */

insert  into `tbl_permission`(`permission_id`,`kode_permission`,`nama_permission`,`kategori`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(1,'VIEW_WALLET_BALANCE','Melihat Saldo Dompet','Dompet','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(2,'CREATE_WALLET','Membuat Dompet Baru','Dompet','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(3,'EDIT_WALLET','Mengubah Data Dompet','Dompet','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(4,'VIEW_TRANSACTION','Melihat Daftar Transaksi','Transaksi','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(5,'CREATE_TRANSACTION','Menambah Transaksi','Transaksi','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(6,'EDIT_TRANSACTION','Mengubah Transaksi','Transaksi','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(7,'DELETE_TRANSACTION','Menghapus Transaksi','Transaksi','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL),
(8,'VIEW_REPORT','Melihat Laporan Keuangan','Laporan','2026-08-29 05:42:27',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `tbl_room` */

DROP TABLE IF EXISTS `tbl_room`;

CREATE TABLE `tbl_room` (
  `room_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_room` varchar(100) NOT NULL,
  `jenis_room` tinyint(1) NOT NULL DEFAULT 1,
  `owner_user_id` bigint(20) unsigned NOT NULL,
  `status_room` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`room_id`),
  KEY `tbl_room_owner_user_id_foreign` (`owner_user_id`),
  CONSTRAINT `tbl_room_owner_user_id_foreign` FOREIGN KEY (`owner_user_id`) REFERENCES `tbl_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_room` */

insert  into `tbl_room`(`room_id`,`nama_room`,`jenis_room`,`owner_user_id`,`status_room`,`keterangan`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(47,'Keuangan Pribadi',1,57,1,'cvbcvb','2026-12-26 22:20:40',57,'2026-12-27 18:20:53',57,NULL,NULL);

/*Table structure for table `tbl_room_member` */

DROP TABLE IF EXISTS `tbl_room_member`;

CREATE TABLE `tbl_room_member` (
  `room_member_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `role` enum('OWNER','VIEWER','EDITOR') NOT NULL DEFAULT 'VIEWER',
  `status_akses` tinyint(1) NOT NULL DEFAULT 1,
  `joined_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`room_member_id`),
  UNIQUE KEY `room_id_user_id` (`room_id`,`user_id`),
  KEY `tbl_room_member_user_id_foreign` (`user_id`),
  CONSTRAINT `tbl_room_member_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `tbl_room` (`room_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_room_member_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_room_member` */

insert  into `tbl_room_member`(`room_member_id`,`room_id`,`user_id`,`role`,`status_akses`,`joined_at`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(46,47,57,'OWNER',1,'2026-12-26 22:20:40','2026-12-26 22:20:40',57,'2026-12-27 17:23:19',NULL),
(54,47,60,'EDITOR',1,'2026-12-26 22:20:40','2026-12-26 22:20:40',57,'2026-12-27 17:23:19',NULL);

/*Table structure for table `tbl_room_member_permission` */

DROP TABLE IF EXISTS `tbl_room_member_permission`;

CREATE TABLE `tbl_room_member_permission` (
  `member_permission_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_member_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `is_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`member_permission_id`),
  KEY `tbl_room_member_permission_room_member_id_foreign` (`room_member_id`),
  KEY `tbl_room_member_permission_permission_id_foreign` (`permission_id`),
  CONSTRAINT `tbl_room_member_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `tbl_permission` (`permission_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_room_member_permission_room_member_id_foreign` FOREIGN KEY (`room_member_id`) REFERENCES `tbl_room_member` (`room_member_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_room_member_permission` */

/*Table structure for table `tbl_transaction` */

DROP TABLE IF EXISTS `tbl_transaction`;

CREATE TABLE `tbl_transaction` (
  `transaction_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `no_referensi` varchar(50) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status_transaksi` enum('PENDING','POSTED') NOT NULL DEFAULT 'POSTED',
  `attachment_url` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachment_url`)),
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`transaction_id`),
  KEY `room_id_tanggal_transaksi` (`room_id`,`tanggal_transaksi`),
  CONSTRAINT `tbl_transaction_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `tbl_room` (`room_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=231 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_transaction` */

insert  into `tbl_transaction`(`transaction_id`,`room_id`,`no_referensi`,`tanggal_transaksi`,`deskripsi`,`status_transaksi`,`attachment_url`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(230,47,'INC-20261227084629','2026-12-27','','POSTED',NULL,'2026-12-27 08:46:29',57,'2026-12-27 08:46:29',0,NULL,NULL);

/*Table structure for table `tbl_transaction_detail` */

DROP TABLE IF EXISTS `tbl_transaction_detail`;

CREATE TABLE `tbl_transaction_detail` (
  `transaction_detail_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `account_id` bigint(20) unsigned NOT NULL,
  `debet` decimal(15,2) NOT NULL DEFAULT 0.00,
  `kredit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`transaction_detail_id`),
  KEY `transaction_id_account_id` (`transaction_id`,`account_id`),
  KEY `tbl_transaction_detail_account_id_foreign` (`account_id`),
  CONSTRAINT `tbl_transaction_detail_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `tbl_account` (`account_id`) ON DELETE CASCADE,
  CONSTRAINT `tbl_transaction_detail_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `tbl_transaction` (`transaction_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=496 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_transaction_detail` */

insert  into `tbl_transaction_detail`(`transaction_detail_id`,`transaction_id`,`account_id`,`debet`,`kredit`,`keterangan`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(494,230,1167,3000.00,0.00,'','2026-12-27 08:46:29',57,'2026-12-27 08:46:29',NULL,NULL,NULL),
(495,230,1146,0.00,3000.00,'','2026-12-27 08:46:29',57,'2026-12-27 08:46:29',NULL,NULL,NULL);

/*Table structure for table `tbl_user_subscription` */

DROP TABLE IF EXISTS `tbl_user_subscription`;

CREATE TABLE `tbl_user_subscription` (
  `subscription_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `start_date` datetime NOT NULL,
  `expired_date` datetime NOT NULL,
  `status_subscription` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`subscription_id`),
  KEY `tbl_user_subscription_user_id_foreign` (`user_id`),
  KEY `tbl_user_subscription_package_id_foreign` (`package_id`),
  CONSTRAINT `tbl_user_subscription_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `tbl_package` (`package_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbl_user_subscription_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_user_subscription` */

/*Table structure for table `tbl_users` */

DROP TABLE IF EXISTS `tbl_users`;

CREATE TABLE `tbl_users` (
  `user_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status_akun` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` datetime DEFAULT NULL,
  `wa_verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `no_wa` (`no_wa`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_users` */

insert  into `tbl_users`(`user_id`,`nama`,`email`,`no_wa`,`password`,`status_akun`,`email_verified_at`,`wa_verified_at`,`created_at`,`created_by`,`updated_at`,`updated_by`,`deleted_at`,`deleted_by`) values 
(57,'Jhoni Bambang Sutejo','jhonibambangsutejo@gmail.com','085296071772','$2y$10$o4t.jxrSWwevm0Bq8O11AeqjQgq4SRYthLQYwL1l13b5Urm2ea/1.',1,NULL,NULL,'0000-00-00 00:00:00',159753,NULL,NULL,NULL,NULL),
(60,'Andi','andi@gmail.com','08529641','$2y$10$o4t.jxrSWwevm0Bq8O11AeqjQgq4SRYthLQYwL1l13b5Urm2ea/1.',1,NULL,NULL,'0000-00-00 00:00:00',159753,NULL,NULL,NULL,NULL),
(62,'Arif','arif@gmail.com','08529641545','$2y$10$o4t.jxrSWwevm0Bq8O11AeqjQgq4SRYthLQYwL1l13b5Urm2ea/1.',1,NULL,NULL,'0000-00-00 00:00:00',159753,NULL,NULL,NULL,NULL);

/*Table structure for table `tbl_wa_report` */

DROP TABLE IF EXISTS `tbl_wa_report`;

CREATE TABLE `tbl_wa_report` (
  `id` varchar(50) NOT NULL,
  `target` varchar(30) NOT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'pending',
  `state` varchar(50) DEFAULT NULL,
  `stateid` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbl_wa_report` */

insert  into `tbl_wa_report`(`id`,`target`,`message`,`status`,`state`,`stateid`,`created_at`,`updated_at`) values 
('193038719','6285296071772','test message php','pending',NULL,NULL,'2026-11-14 18:24:29',NULL),
('193039033','6285296071772','test message php','pending',NULL,NULL,'2026-11-14 18:27:35',NULL),
('193039182','6285296071772','test message php','pending',NULL,NULL,'2026-11-14 18:28:53',NULL),
('193039621','6285296071772','test message php','pending',NULL,NULL,'2026-11-14 18:31:56',NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
