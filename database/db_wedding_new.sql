-- Updated Database Schema for Wedding Organizer
-- Add role field to tb_user table

-- First, add the role column to existing tb_user table
ALTER TABLE `tb_user` ADD COLUMN `role` enum('admin','user') NOT NULL DEFAULT 'user' AFTER `password`;

-- Insert default admin user
INSERT INTO `tb_user` (`name`, `username`, `password`, `role`, `created_at`) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW()), -- password: password
('Demo User', 'user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NOW()); -- password: password

-- Sample wedding packages (optional)
INSERT INTO `tb_catalogues` (`images`, `package_name`, `description`, `price`, `status_publish`, `user_id`, `created_at`) VALUES
('', 'Paket Akad', 'Paket pernikahan ekonomis dengan fasilitas dasar:\n- Dekorasi simple\n- Fotografi 4 jam\n- 1 MC\n- Sound system dasar\n- Makan untuk 100 orang', 15000000, 'Y', 1, NOW()),
('', 'Paket Bridge', 'Paket pernikahan menengah dengan fasilitas lengkap:\n- Dekorasi mewah\n- Fotografi & videografi 6 jam\n- MC profesional\n- Sound system premium\n- Makan untuk 200 orang\n- Bunga pelaminan', 25000000, 'Y', 1, NOW()),
('', 'Paket Lengkap', 'Paket pernikahan premium dengan fasilitas mewah:\n- Dekorasi super mewah\n- Fotografi & videografi full day\n- 2 MC profesional\n- Sound system premium + LED screen\n- Makan untuk 300 orang\n- Bunga pelaminan mewah\n- Organizer lengkap', 40000000, 'Y', 1, NOW());

-- Complete database schema (for reference)
-- This shows the complete structure if creating from scratch

/*
CREATE TABLE `tb_user` (
  `useri_id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password` varchar(256) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`useri_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_catalogues` (
  `catalogue_id` int(11) NOT NULL AUTO_INCREMENT,
  `images` varchar(100) NOT NULL,
  `package_name` varchar(256) NOT NULL,
  `description` text NOT NULL,
  `price` int(11) NOT NULL,
  `status_publish` enum('Y','N') NOT NULL,
  `user_id` int(4) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`catalogue_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_id_tb_catalogues_idx` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`useri_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_order` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `catalogue_id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(256) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `wedding_date` date NOT NULL,
  `status` enum('requested','approved') NOT NULL,
  `user_id` int(5) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `catalogue_id` (`catalogue_id`),
  CONSTRAINT `catalogue_idtb_order_idx` FOREIGN KEY (`catalogue_id`) REFERENCES `tb_catalogues` (`catalogue_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tb_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_name` varchar(256) NOT NULL,
  `phone_number1` varchar(15) NOT NULL,
  `phone_number2` varchar(15) NOT NULL,
  `email1` varchar(80) NOT NULL,
  `email2` varchar(80) NOT NULL,
  `address` text NOT NULL,
  `maps` text NOT NULL,
  `Logo` varchar(80) NOT NULL,
  `Facebook_url` varchar(256) NOT NULL,
  `Instagram_url` varchar(256) NOT NULL,
  `Youtube_url` varchar(256) NOT NULL,
  `Header_bussines_hour` varchar(160) NOT NULL,
  `Time_bussines_hour` text NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
*/