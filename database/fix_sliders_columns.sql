-- =============================================
-- Fix tabel sliders: tambahkan kolom video & type
-- Jalankan di HeidiSQL: File > Run SQL file
-- =============================================

USE `kecamatan_tahunan_laravel`;

-- Cek dan tambah kolom 'video' jika belum ada
SET @col_video = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'kecamatan_tahunan_laravel'
    AND TABLE_NAME = 'sliders'
    AND COLUMN_NAME = 'video'
);

SET @col_type = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'kecamatan_tahunan_laravel'
    AND TABLE_NAME = 'sliders'
    AND COLUMN_NAME = 'type'
);

-- Tambah kolom video jika belum ada
SET @sql_video = IF(@col_video = 0,
    'ALTER TABLE `sliders` ADD COLUMN `video` varchar(255) NULL AFTER `image`',
    'SELECT "Kolom video sudah ada" AS info'
);
PREPARE stmt FROM @sql_video;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Tambah kolom type jika belum ada
SET @sql_type = IF(@col_type = 0,
    'ALTER TABLE `sliders` ADD COLUMN `type` ENUM(''image'',''video'') NOT NULL DEFAULT ''image'' AFTER `video`',
    'SELECT "Kolom type sudah ada" AS info'
);
PREPARE stmt FROM @sql_type;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update data yang ada agar type = image (default)
UPDATE `sliders` SET `type` = 'image' WHERE `type` IS NULL OR `type` = '';

-- Verifikasi
DESCRIBE `sliders`;

SELECT 'Kolom video dan type berhasil ditambahkan ke tabel sliders!' AS STATUS;
