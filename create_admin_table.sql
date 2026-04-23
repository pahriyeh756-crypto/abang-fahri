-- SQL untuk membuat tabel admin
-- Jalankan ini di phpMyAdmin atau MySQL CLI setelah memastikan DB 'serkom_abangfahri' ada

CREATE DATABASE IF NOT EXISTS `serkom_abangfahri`;
USE `serkom_abangfahri`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh insert admin pertama (password: 'admin123' hashed)
-- INSERT INTO `admin` (`nama`, `email`, `password`) VALUES ('Admin Utama', 'admin@smkalfalah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
