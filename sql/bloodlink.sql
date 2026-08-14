-- ============================================================
-- FILE: sql/bloodlink.sql
-- PURPOSE: Full database dump — import once in phpMyAdmin
--          or run: mysql -u root -p < bloodlink.sql
-- VERSION: 2.0 (Upgraded — BloodLink KUET)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Create & select database
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `bloodlink_kuet`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bloodlink_kuet`;

-- --------------------------------------------------------
-- Table: admins
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id`       INT(11)      NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50)  NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin: username=admin | password=admin123
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$YnNUmKdNYyUSmVEG9JLXQ.pBm.yRHkf0MFtDijzM8p3CxMU3oQYWe')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- --------------------------------------------------------
-- Table: areas
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `areas` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `area_name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `areas` (`id`, `area_name`) VALUES
(1, 'Boyra'),
(2, 'Daulatpur'),
(3, 'Khalishpur'),
(4, 'KUET Campus'),
(5, 'Sonadanga')
ON DUPLICATE KEY UPDATE `area_name`=`area_name`;

-- --------------------------------------------------------
-- Table: donors (v2 — added email, notes columns)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `donors` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `blood_group`  ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `phone`        VARCHAR(20)  NOT NULL,
  `email`        VARCHAR(100) DEFAULT NULL,
  `area`         VARCHAR(100) DEFAULT NULL,
  `last_donated` DATE         DEFAULT NULL,
  `is_available` TINYINT(1)   DEFAULT 1,
  `notes`        TEXT         DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add new columns if upgrading from v1
ALTER TABLE `donors`
  ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) DEFAULT NULL AFTER `phone`,
  ADD COLUMN IF NOT EXISTS `notes` TEXT DEFAULT NULL AFTER `is_available`;

INSERT INTO `donors` (`name`, `blood_group`, `phone`, `area`, `last_donated`, `is_available`) VALUES
-- Original community donors
('Md. Rafiqul Islam',        'A+',  '01711223344', 'KUET Campus', '2025-10-12', 1),
('Fatema Khatun',            'B+',  '01812334455', 'Boyra',       '2025-08-20', 1),
('Shafiqur Rahman',          'O+',  '01911445566', 'Sonadanga',   '2026-01-05', 0),
('Nasrin Akter',             'AB+', '01611556677', 'Khalishpur',  '2025-11-30', 1),
('Md. Jahangir',             'B-',  '01711667788', 'KUET Campus', '2025-09-14', 1),
('Taslima Begum',            'A-',  '01512778899', 'Daulatpur',   '2025-12-22', 1),
('Rakibul Hasan',            'O-',  '01811889900', 'Boyra',       '2025-07-03', 0),
('Sumaiya Islam',            'AB-', '01712990011', 'KUET Campus', '2026-02-18', 1),
('Imran Hossain',            'A+',  '01911001122', 'Sonadanga',   '2025-10-30', 1),
('Rubina Parvin',            'B+',  '01612112233', 'Khalishpur',  '2026-03-07', 1),
('Sohel Rana',               'O+',  '01812223344', 'Daulatpur',   '2025-06-19', 0),
('Mariam Noor',              'A-',  '01512334455', 'KUET Campus', '2026-01-15', 1),
-- KUET Campus donors
('Safwan Ahmed',             'O+',  '01711234567', 'KUET Campus', NULL, 1),
('Sheikh Srabon Ahmed',      'A+',  '01812345678', 'KUET Campus', NULL, 1),
('Snigdha Akter',            'B+',  '01913456789', 'KUET Campus', NULL, 1),
('Md. Shafiul Alam',         'AB+', '01514567890', 'KUET Campus', NULL, 1),
('Md. Adib Ul Islam Amman',  'O-',  '01615678901', 'KUET Campus', NULL, 1),
('Pronab Biswas',            'A-',  '01716789012', 'KUET Campus', NULL, 1),
('Pias Das',                 'B-',  '01817890123', 'KUET Campus', NULL, 1),
('Sayanta Das',              'AB-', '01918901234', 'KUET Campus', NULL, 1),
('Beshakha Deb',             'O+',  '01519012345', 'KUET Campus', NULL, 1),
('Bannya Dey',               'A+',  '01610123456', 'KUET Campus', NULL, 1),
('Zulkar Nain Dip',          'B+',  '01711987654', 'KUET Campus', NULL, 1),
('Debroop Ghosh Dostider',   'AB+', '01812876543', 'KUET Campus', NULL, 1),
('Shruti Dutta',             'O-',  '01913765432', 'KUET Campus', NULL, 1),
('H. M. Fahim',              'A+',  '01514654321', 'KUET Campus', NULL, 1),
('Md. Robayet Ferdaus',      'B+',  '01615543210', 'KUET Campus', NULL, 1),
('Indrajit Gupta',           'O+',  '01716432109', 'KUET Campus', NULL, 1),
('Ahsan Habib',              'AB+', '01817321098', 'KUET Campus', NULL, 1),
('Khondker Fuad Hasan',      'A-',  '01918210987', 'KUET Campus', NULL, 1),
('Md. Khalid Hassan',        'B-',  '01519109876', 'KUET Campus', NULL, 1),
('Md. Mahmudul Hassan',      'O+',  '01610098765', 'KUET Campus', NULL, 1),
('Md. Asiful Hossain',       'A+',  '01711112233', 'KUET Campus', NULL, 1),
('Shahnewaj Hossain',        'B+',  '01812223345', 'KUET Campus', NULL, 1),
('Naeem Ahmed Ifti',         'AB+', '01913334455', 'KUET Campus', NULL, 1),
('Aminul Islam Iyad',        'O-',  '01514445566', 'KUET Campus', NULL, 1),
('Israt Jahan',              'A+',  '01615556677', 'KUET Campus', NULL, 1),
('Md. Julkifol',             'B+',  '01716667788', 'KUET Campus', NULL, 1),
('Ashik Kamran',             'O+',  '01817778899', 'KUET Campus', NULL, 1),
('Md. Mehedi Hasan Khan',    'AB-', '01918889900', 'KUET Campus', NULL, 1),
('Tammim Farhan Khan',       'A-',  '01519990011', 'KUET Campus', NULL, 1),
('Progga Labanya',           'O+',  '01610123987', 'KUET Campus', NULL, 1),
('Sudipto Majumder',         'B+',  '01711234876', 'KUET Campus', NULL, 1),
('Jannatum Marjan',          'A+',  '01812345765', 'KUET Campus', NULL, 1),
('Md. Kamruzzaman',          'AB+', '01913456654', 'KUET Campus', NULL, 1),
('Kalyan Mondal',            'O-',  '01514567543', 'KUET Campus', NULL, 1),
('Shuvronil Mondal',         'B-',  '01615678432', 'KUET Campus', NULL, 1),
('Humayra Morshed',          'A+',  '01716789321', 'KUET Campus', NULL, 1),
('Md. Asif Mustafa',         'O+',  '01817890210', 'KUET Campus', NULL, 1),
('Md. Nahidul Islam Niloy',  'AB+', '01918901109', 'KUET Campus', NULL, 1),
('Rakib Hasan Omi',          'B+',  '01519012019', 'KUET Campus', NULL, 1),
('Soumitro Paul',            'A-',  '01610123028', 'KUET Campus', NULL, 1),
('Arindol Paul Peush',       'O+',  '01711345037', 'KUET Campus', NULL, 1),
('Subah Tasnim Proba',       'AB-', '01812456046', 'KUET Campus', NULL, 1),
('Israt Jahan Pushpo',       'B+',  '01913567055', 'KUET Campus', NULL, 1),
('Hrittika Roy',             'A+',  '01514678064', 'KUET Campus', NULL, 1),
('Salman Abu Sakib',         'O-',  '01615789073', 'KUET Campus', NULL, 1),
('Samiul Islam Khan Sami',   'AB+', '01716890082', 'KUET Campus', NULL, 1),
('Argho Sen',                'B+',  '01817901091', 'KUET Campus', NULL, 1),
('Hamid Shahriar',           'A+',  '01918012001', 'KUET Campus', NULL, 1),
('Ashikur Rahman Shanto',    'O+',  '01519123112', 'KUET Campus', NULL, 1),
('Muhammed Shabab Sharif',   'AB+', '01610234223', 'KUET Campus', NULL, 1),
('Shifat Ibne Shivly',       'B-',  '01711345334', 'KUET Campus', NULL, 1),
('Zulfiqar Haider Siddique', 'A-',  '01812456445', 'KUET Campus', NULL, 1),
('Kashfia Tabassum',         'O+',  '01913567556', 'KUET Campus', NULL, 1),
('Samia Tabassum',           'B+',  '01514678667', 'KUET Campus', NULL, 1),
('Fariha Tahsin',            'A+',  '01615789778', 'KUET Campus', NULL, 1),
('Nabila Tahsin',            'AB+', '01716890889', 'KUET Campus', NULL, 1),
('Tasnia Tasin',             'O-',  '01817901990', 'KUET Campus', NULL, 1),
('Nuzhat Tabassum Tasmia',   'B+',  '01918012111', 'KUET Campus', NULL, 1),
('Umma Jarin Toba',          'A+',  '01519234222', 'KUET Campus', NULL, 1);

-- --------------------------------------------------------
-- Table: hospitals
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `hospitals` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(150) NOT NULL,
  `address`        VARCHAR(255) DEFAULT NULL,
  `area`           VARCHAR(100) DEFAULT NULL,
  `phone`          VARCHAR(20)  DEFAULT NULL,
  `has_blood_bank` TINYINT(1)   DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `hospitals` (`name`, `address`, `area`, `phone`, `has_blood_bank`) VALUES
('Khulna Medical College Hospital', 'KDA Ave, Khulna',           'Sonadanga',  '041722080', 1),
('250 Bed General Hospital',        'Boyra, Khulna',             'Boyra',      '041761340', 1),
('KUET Medical Centre',             'KUET Campus, Khulna',       'KUET Campus','041769468', 0),
('Ad-din Hospital Khulna',          'Shibbari, Khulna',          'Khalishpur', '041760042', 1),
('Popular Diagnostic Centre',       'KDA Commercial Area',       'Sonadanga',  '041729999', 0),
('Islami Bank Hospital',            'Rupsha, Khulna',            'Daulatpur',  '041811122', 1),
('Khulna City Hospital',            'Khan-e-Subur Road, Khulna', 'Sonadanga',  '041722100', 0),
('Gazi Medical College Hospital',   'Boyra, Khulna',             'Boyra',      '041761500', 1);

-- --------------------------------------------------------
-- Table: blood_requests (NEW v2)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blood_requests` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `requester_name` VARCHAR(100) NOT NULL,
  `phone`          VARCHAR(20)  NOT NULL,
  `blood_group`    ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  `area`           VARCHAR(100) DEFAULT NULL,
  `hospital`       VARCHAR(150) DEFAULT NULL,
  `urgency`        ENUM('critical','urgent','normal') DEFAULT 'urgent',
  `message`        TEXT         DEFAULT NULL,
  `is_resolved`    TINYINT(1)   DEFAULT 0,
  `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: activity_log (NEW v2)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `admin_name` VARCHAR(50)  NOT NULL,
  `action`     VARCHAR(50)  NOT NULL,
  `target`     VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;

-- ============================================================
-- ADMIN CREDENTIALS
-- Username: admin | Password: admin123
-- Change password after import!
-- ============================================================