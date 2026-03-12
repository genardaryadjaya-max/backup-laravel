-- =============================================
-- Buat tabel yang kurang (layanans & agendas)
-- Jalankan di HeidiSQL setelah import FULL.sql
-- =============================================

USE `kecamatan_tahunan_laravel`;

-- =============================================
-- TABLE: layanans
-- =============================================
CREATE TABLE IF NOT EXISTS `layanans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data contoh layanan
INSERT INTO `layanans` (`name`, `icon`, `url`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
('Kartu Tanda Penduduk (KTP)', 'id-card', NULL, 1, 1, NOW(), NOW()),
('Kartu Keluarga (KK)', 'users', NULL, 1, 2, NOW(), NOW()),
('Surat Keterangan', 'file-text', NULL, 1, 3, NOW(), NOW()),
('Akta Kelahiran', 'baby', NULL, 1, 4, NOW(), NOW()),
('Surat Domisili', 'home', NULL, 1, 5, NOW(), NOW()),
('Legalisir Dokumen', 'stamp', NULL, 1, 6, NOW(), NOW());

-- =============================================
-- TABLE: agendas
-- =============================================
CREATE TABLE IF NOT EXISTS `agendas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `date_time` datetime NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data contoh agenda
INSERT INTO `agendas` (`title`, `date_time`, `location`, `link`, `is_active`, `created_at`, `updated_at`) VALUES
('Rapat Koordinasi Kecamatan', DATE_ADD(NOW(), INTERVAL 3 DAY), 'Aula Kecamatan Tahunan', NULL, 1, NOW(), NOW()),
('Pelayanan Terpadu Satu Pintu', DATE_ADD(NOW(), INTERVAL 7 DAY), 'Kantor Kecamatan Tahunan', NULL, 1, NOW(), NOW()),
('Musyawarah Desa', DATE_ADD(NOW(), INTERVAL 14 DAY), 'Balai Desa Tahunan', NULL, 1, NOW(), NOW());

-- =============================================
-- Update tabel migrations agar laravel tahu sudah dijalankan
-- =============================================
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('2026_02_22_164608_create_layanans_table', 99),
('2026_02_22_164620_create_agendas_table', 99);

SELECT 'Tabel layanans dan agendas berhasil dibuat!' AS STATUS;
