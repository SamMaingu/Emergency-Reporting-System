-- Emergency Reporting System (ERS) Database Schema
-- Version 1.0

-- Create the main database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `ers_db`;
USE `ers_db`;

-- Table structure for `departments`
CREATE TABLE `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table structure for `categories`
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table structure for `users` (System Administrator and Department Users)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, -- To store hashed password
  `role` ENUM('Administrator', 'Department') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table structure for `reports` (Emergency Incidents)
CREATE TABLE `reports` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tracking_id` VARCHAR(20) NOT NULL UNIQUE,
  `department_id` INT,
  `category_id` INT,
  `priority` ENUM('High', 'Medium', 'Low') NOT NULL,
  `description` TEXT NOT NULL,
  `latitude` DECIMAL(10, 8) NOT NULL,
  `longitude` DECIMAL(11, 8) NOT NULL,
  `manual_location` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Submitted', 'Under Review', 'Assigned', 'In Progress', 'Resolved', 'Rejected') DEFAULT 'Submitted',
  `reporter_ip` VARCHAR(45) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
  INDEX(`status`),
  INDEX(`priority`)
) ENGINE=InnoDB;

-- Table structure for `report_images` (Evidence for incidents)
CREATE TABLE `report_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`report_id`) REFERENCES `reports`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table structure for `otps` (For report submission verification)
CREATE TABLE `otps` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reporter_ip` VARCHAR(45) NOT NULL,
  `otp_code` VARCHAR(255) NOT NULL, -- To store hashed OTP
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(`reporter_ip`)
) ENGINE=InnoDB;

-- Pre-populating `departments` and `categories` with some default data
INSERT INTO `departments` (`name`) VALUES 
('Police'), 
('Fire Department'), 
('Medical Services');

INSERT INTO `categories` (`name`) VALUES 
('Traffic Accident'), 
('Theft / Robbery'), 
('Fire Outbreak'), 
('Medical Emergency'), 
('Assault'),
('Other');
