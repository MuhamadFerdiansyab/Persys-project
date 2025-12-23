-- PERSYS Database Schema
-- Run via MySQL client or load automatically with setup.php

CREATE DATABASE IF NOT EXISTS `persys_db`
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_general_ci;

USE `persys_db`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`share_id` VARCHAR(50) NOT NULL UNIQUE,
	`nama` VARCHAR(100) NOT NULL,
	`password` VARCHAR(255) NOT NULL,
	`jabatan` VARCHAR(100) DEFAULT NULL,
	`bagian` VARCHAR(100) DEFAULT NULL,
	`departemen` VARCHAR(100) DEFAULT NULL,
	`plant_id` VARCHAR(50) DEFAULT NULL,
	`level_user` ENUM('User','GA','ER','Admin') NOT NULL DEFAULT 'User',
	`status` ENUM('on','off') NOT NULL DEFAULT 'on',
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX `idx_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Kategori Permit table
CREATE TABLE IF NOT EXISTS `kategori_permit` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`nama_kategori` VARCHAR(100) NOT NULL,
	`kode_kategori` VARCHAR(20) NOT NULL UNIQUE,
	`deskripsi` TEXT,
	`status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Permit table
CREATE TABLE IF NOT EXISTS `permit` (
	`id` INT AUTO_INCREMENT PRIMARY KEY,
	`nomor_permit` VARCHAR(50) NOT NULL UNIQUE,
	`judul_permit` VARCHAR(255) NOT NULL,
	`kategori_id` INT NOT NULL,
	`tipe_permit` VARCHAR(100) NOT NULL,
	`plant_id` VARCHAR(50) NOT NULL,
	`file_pdf` VARCHAR(255) DEFAULT NULL,
	`status_permit` ENUM('draft','pending','approved','rejected') NOT NULL DEFAULT 'draft',
	`user_id` INT NOT NULL,
	`tanggal_permit` DATE NOT NULL,
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT `fk_permit_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_permit`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT `fk_permit_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

