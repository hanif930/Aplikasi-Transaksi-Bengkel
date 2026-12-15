-- Database Schema for Sistem Manajemen Bengkel Mobil (AutoBengkel MVC)
-- Engine: MySQL / MariaDB (Compatible with XAMPP / Native PHP)

CREATE DATABASE IF NOT EXISTS `bengkel_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bengkel_db`;

-- 1. Tabel Users (Admin, Mekanik, Petugas)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'mechanic', 'customer') NOT NULL DEFAULT 'customer',
    `phone` VARCHAR(20) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel Customers (Pelanggan)
CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NULL,
    `address` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel Vehicles (Data Kendaraan Mobil / Motor)
CREATE TABLE IF NOT EXISTS `vehicles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `license_plate` VARCHAR(20) NOT NULL,
    `brand` VARCHAR(50) NOT NULL,
    `model` VARCHAR(50) NOT NULL,
    `year` INT NULL,
    `color` VARCHAR(30) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel Services (Katalog Layanan & Jasa)
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `category` VARCHAR(50) NOT NULL DEFAULT 'Servis Rutin',
    `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `estimated_time` INT NOT NULL DEFAULT 60 COMMENT 'Waktu pengerjaan dalam menit',
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel Spareparts (Daftar Spare Part & Stok)
CREATE TABLE IF NOT EXISTS `spareparts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `buy_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `sell_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `stock` INT NOT NULL DEFAULT 0,
    `min_stock` INT NOT NULL DEFAULT 5,
    `unit` VARCHAR(20) NOT NULL DEFAULT 'Pcs',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Tabel Bookings (Booking Service Online & Antrean)
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(20) NOT NULL UNIQUE,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_phone` VARCHAR(20) NOT NULL,
    `license_plate` VARCHAR(20) NOT NULL,
    `vehicle_brand_model` VARCHAR(100) NOT NULL,
    `service_id` INT NULL,
    `service_type` VARCHAR(100) NOT NULL,
    `booking_date` DATE NOT NULL,
    `booking_time` TIME NOT NULL,
    `complaint` TEXT NULL,
    `queue_number` INT NULL,
    `status` ENUM('booked', 'checked_in', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'booked',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 7. Tabel Work Orders (Surat Perintah Kerja Bengkel)
CREATE TABLE IF NOT EXISTS `work_orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `wo_number` VARCHAR(30) NOT NULL UNIQUE,
    `booking_id` INT NULL,
    `customer_id` INT NOT NULL,
    `vehicle_id` INT NOT NULL,
    `mechanic_id` INT NULL,
    `status` ENUM('queued', 'in_progress', 'testing', 'completed', 'invoiced') NOT NULL DEFAULT 'queued',
    `progress_notes` TEXT NULL,
    `odometer` INT NULL DEFAULT 0,
    `total_services` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_spareparts` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `grand_total` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`mechanic_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. Detail Item Layanan Work Order
CREATE TABLE IF NOT EXISTS `work_order_services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `work_order_id` INT NOT NULL,
    `service_id` INT NULL,
    `service_name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`work_order_id`) REFERENCES `work_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 9. Detail Item Sparepart Work Order
CREATE TABLE IF NOT EXISTS `work_order_spareparts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `work_order_id` INT NOT NULL,
    `sparepart_id` INT NOT NULL,
    `sparepart_name` VARCHAR(100) NOT NULL,
    `qty` INT NOT NULL DEFAULT 1,
    `price` DECIMAL(12,2) NOT NULL,
    `subtotal` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`work_order_id`) REFERENCES `work_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts`(`id`)
) ENGINE=InnoDB;

-- 10. Mutasi Inventaris (Barang Masuk & Keluar)
CREATE TABLE IF NOT EXISTS `inventory_mutations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `sparepart_id` INT NOT NULL,
    `type` ENUM('in', 'out') NOT NULL,
    `qty` INT NOT NULL,
    `notes` VARCHAR(255) NULL,
    `reference_no` VARCHAR(50) NULL,
    `created_by` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 11. Transaksi & Pembayaran (Invoice / Nota)
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
    `work_order_id` INT NOT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `paid_amount` DECIMAL(12,2) NOT NULL,
    `change_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `payment_method` ENUM('cash', 'transfer', 'qris', 'debit') NOT NULL DEFAULT 'cash',
    `payment_status` ENUM('unpaid', 'paid') NOT NULL DEFAULT 'paid',
    `transaction_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`work_order_id`) REFERENCES `work_orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data Awal (Seeds)
-- Password untuk semua user adalah: admin123
INSERT INTO `users` (`username`, `password`, `name`, `role`, `phone`) VALUES
('admin', '$2y$10$w8g8Q0Q3QhO1iGZ7Y7nF5eeM5W9RjPzQO4v1r8r5CqU7E0sPjQ0QG', 'Super Admin Bengkel', 'admin', '081234567890'),
('budi_mekanik', '$2y$10$w8g8Q0Q3QhO1iGZ7Y7nF5eeM5W9RjPzQO4v1r8r5CqU7E0sPjQ0QG', 'Budi Santoso (Mekanik Senior)', 'mechanic', '082345678901'),
('agus_mekanik', '$2y$10$w8g8Q0Q3QhO1iGZ7Y7nF5eeM5W9RjPzQO4v1r8r5CqU7E0sPjQ0QG', 'Agus Prasetyo (Mekanik)', 'mechanic', '083456789012');

-- Data Layanan & Harga
INSERT INTO `services` (`name`, `category`, `price`, `estimated_time`, `description`) VALUES
('Tune Up Lengkap Mobil', 'Mesin & Kelistrikan', 350000.00, 90, 'Pembersihan injector, throttle body, cek busi, scanner OBD2'),
('Ganti Oli & Filter Oli', 'Servis Rutin', 75000.00, 30, 'Jasa ganti oli mesin dan penggantian filter oli'),
('Spooring 3D & Balancing 4 Roda', 'Kaki-kaki & Ban', 250000.00, 60, 'Penyelarasan sudut roda presisi komputer dan balancing 4 ban'),
('Servis AC Mobil Lengkap', 'AC & Interior', 450000.00, 120, 'Kuras oli kompresor, flushing, cuci evaporator, ganti freon R134a'),
('Overhaul / Kuras Rem 4 Roda', 'Pengereman', 180000.00, 60, 'Pembersihan kaliper, bleeding minyak rem, amplas kampas'),
('Pengecekan Umum / General Checkup', 'Inspeksi', 100000.00, 45, 'Inspeksi 50 titik kelayakan kendaraan');

-- Data Spareparts Awal
INSERT INTO `spareparts` (`code`, `name`, `category`, `buy_price`, `sell_price`, `stock`, `min_stock`, `unit`) VALUES
('OLI-MOT-5W30', 'Oli Mobil Motul 5W-30 (1 Liter)', 'Pelumas', 110000.00, 145000.00, 24, 6, 'Botol'),
('OLI-SHL-10W40', 'Oli Shell Helix HX7 10W-40 (4 Liter)', 'Pelumas', 260000.00, 330000.00, 15, 4, 'Galon'),
('FLT-AVZ-01', 'Filter Oli Toyota Avanza / Xenia', 'Filter', 30000.00, 45000.00, 20, 5, 'Pcs'),
('FLT-INNV-02', 'Filter Udara Toyota Innova Bensin', 'Filter', 65000.00, 95000.00, 12, 3, 'Pcs'),
('BSI-DEN-IRID', 'Busi Iridium Denso IKH20 (4 Pcs)', 'Pengapian', 280000.00, 360000.00, 10, 2, 'Set'),
('KPS-REM-AVZ', 'Kampas Rem Depan Avanza/Rush (Bendix)', 'Pengereman', 190000.00, 250000.00, 8, 3, 'Set'),
('FRN-R134A', 'Freon Klea R134a Kaleng', 'AC', 55000.00, 85000.00, 18, 4, 'Kaleng');

-- Contoh Pelanggan & Kendaraan
INSERT INTO `customers` (`name`, `phone`, `email`, `address`) VALUES
('Hendra Wijaya', '081198765432', 'hendra@gmail.com', 'Jl. Sudirman No. 45, Jakarta'),
('Siti Rahmawati', '081234891122', 'siti@yahoo.com', 'Jl. Melati Indah No. 12, Bandung');

INSERT INTO `vehicles` (`customer_id`, `license_plate`, `brand`, `model`, `year`, `color`) VALUES
(1, 'B 1234 CD', 'Toyota', 'Avanza 1.3 G', 2019, 'Silver Metalik'),
(2, 'D 5678 EF', 'Honda', 'HR-V 1.5 E', 2021, 'Putih Mutiara');

-- Contoh Booking Masuk
INSERT INTO `bookings` (`booking_code`, `customer_name`, `customer_phone`, `license_plate`, `vehicle_brand_model`, `service_id`, `service_type`, `booking_date`, `booking_time`, `complaint`, `queue_number`, `status`) VALUES
('BK-20261122-001', 'Hendra Wijaya', '081198765432', 'B 1234 CD', 'Toyota Avanza 1.3 G', 1, 'Tune Up Lengkap Mobil', CURDATE(), '09:00:00', 'Tarikan agak berat dan konsumsi bbm boros', 1, 'in_progress'),
('BK-20261122-002', 'Siti Rahmawati', '081234891122', 'D 5678 EF', 'Honda HR-V 1.5 E', 2, 'Ganti Oli & Filter Oli', CURDATE(), '10:30:00', 'Waktunya servis berkala 30.000 km', 2, 'checked_in'),
('BK-20261122-003', 'Andi Pratama', '085712345678', 'B 9012 ZZZ', 'Mitsubishi Xpander', 4, 'Servis AC Mobil Lengkap', CURDATE(), '13:00:00', 'AC kurang dingin saat siang hari', 3, 'booked');

-- Contoh Work Order
INSERT INTO `work_orders` (`wo_number`, `booking_id`, `customer_id`, `vehicle_id`, `mechanic_id`, `status`, `progress_notes`, `odometer`, `total_services`, `total_spareparts`, `grand_total`) VALUES
('WO-20261122-001', 1, 1, 1, 2, 'in_progress', 'Sedang proses pembersihan throttle body dan scan sensor OBD2', 54200, 350000.00, 360000.00, 710000.00);

INSERT INTO `work_order_services` (`work_order_id`, `service_id`, `service_name`, `price`) VALUES
(1, 1, 'Tune Up Lengkap Mobil', 350000.00);

INSERT INTO `work_order_spareparts` (`work_order_id`, `sparepart_id`, `sparepart_name`, `qty`, `price`, `subtotal`) VALUES
(1, 5, 'Busi Iridium Denso IKH20 (4 Pcs)', 1, 360000.00, 360000.00);
