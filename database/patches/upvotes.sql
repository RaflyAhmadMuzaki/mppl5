-- PERINGATAN: DROP TABLE hanya aman jika belum ada dukungan tersimpan.
DROP TABLE IF EXISTS `report_upvotes`;
CREATE TABLE `report_upvotes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `report_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report_upvotes_report_user_unique` (`report_id`,`user_id`),
  KEY `report_upvotes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Jalankan baris di bawah HANYA jika kolom belum ada (error "Duplicate column" aman diabaikan):
ALTER TABLE `reports` ADD COLUMN `upvote_count` int unsigned NOT NULL DEFAULT 0;
