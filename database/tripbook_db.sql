-- TripBook Final Lab Database Schema
-- Importable directly in phpMyAdmin or via MySQL CLI

CREATE DATABASE IF NOT EXISTS `tripbook_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tripbook_db`;

-- 1. Admins table (Admin Registration & Authentication)
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `admin_code` VARCHAR(20) NOT NULL UNIQUE,
    `department` ENUM('administration', 'operations', 'support') NOT NULL DEFAULT 'administration',
    `joining_date` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Users table (Registered platform users managed by Admin)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL DEFAULT '01700000000',
    `role` ENUM('admin', 'customer', 'manager', 'seller') NOT NULL DEFAULT 'customer',
    `status` ENUM('active', 'pending', 'suspended') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Bookings table (Ticket booking records managed by Admin)
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(20) NOT NULL UNIQUE,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_email` VARCHAR(120) NOT NULL,
    `travel_type` ENUM('bus', 'train', 'air') NOT NULL,
    `route_destination` VARCHAR(150) NOT NULL,
    `travel_date` DATE NOT NULL,
    `fare` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Travel Services table (Available Bus/Train/Air routes)
CREATE TABLE IF NOT EXISTS `travel_services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `service_code` VARCHAR(20) NOT NULL UNIQUE,
    `service_name` VARCHAR(120) NOT NULL,
    `travel_type` ENUM('bus', 'train', 'air') NOT NULL,
    `route` VARCHAR(150) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `seats_available` INT NOT NULL DEFAULT 40,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Manager Operations Updates table
CREATE TABLE IF NOT EXISTS `manager_updates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `manager_name` VARCHAR(100) NOT NULL,
    `manager_email` VARCHAR(120) NOT NULL,
    `operation` ENUM('booking-review', 'service-update', 'customer-support', 'incident-report') NOT NULL,
    `booking_reference` VARCHAR(20) DEFAULT NULL,
    `priority` ENUM('normal', 'high', 'urgent') NOT NULL DEFAULT 'normal',
    `notes` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed default Admin account (Password: Admin123)
INSERT IGNORE INTO `admins` (`full_name`, `email`, `phone`, `username`, `password_hash`, `admin_code`, `department`, `joining_date`) VALUES
('System Admin', 'admin@tripbook.com', '01711000001', 'admin', '$2y$12$cl743ezZJ6IYMqyo3K5qRuFGVL./HkzvJZqyl78Jk4UP8RCZGJiIO', 'ADM-1001', 'administration', '2026-01-15');

-- Seed Users
INSERT IGNORE INTO `users` (`id`, `full_name`, `email`, `phone`, `role`, `status`) VALUES
(101, 'Rahim Ahmed', 'rahim@example.com', '01712345678', 'customer', 'active'),
(102, 'Karim Hasan', 'karim@example.com', '01812345679', 'manager', 'active'),
(103, 'Sumaiya Akter', 'sumaiya@example.com', '01912345680', 'seller', 'pending'),
(104, 'Nadia Islam', 'nadia@example.com', '01612345681', 'customer', 'active'),
(105, 'Tanvir Hossain', 'tanvir@example.com', '01712345682', 'customer', 'suspended');

-- Seed Bookings
INSERT IGNORE INTO `bookings` (`booking_code`, `customer_name`, `customer_email`, `travel_type`, `route_destination`, `travel_date`, `fare`, `status`) VALUES
('TB1001', 'Rahim Ahmed', 'rahim@example.com', 'bus', 'Dhaka to Chattogram', '2026-12-22', 1200.00, 'confirmed'),
('TB1002', 'Karim Hasan', 'karim@example.com', 'train', 'Dhaka to Khulna', '2026-12-24', 850.00, 'pending'),
('TB1003', 'Sumaiya Akter', 'sumaiya@example.com', 'air', 'Dhaka to Cox''s Bazar', '2026-12-26', 5500.00, 'confirmed'),
('TB1004', 'Nadia Islam', 'nadia@example.com', 'bus', 'Dhaka to Sylhet', '2026-12-28', 900.00, 'cancelled'),
('TB1005', 'Tanvir Hossain', 'tanvir@example.com', 'train', 'Dhaka to Rajshahi', '2026-12-30', 750.00, 'pending');

-- Seed Travel Services
INSERT IGNORE INTO `travel_services` (`service_code`, `service_name`, `travel_type`, `route`, `price`, `seats_available`, `status`) VALUES
('SRV-101', 'Green Line Express', 'bus', 'Dhaka to Chattogram', 1200.00, 36, 'active'),
('SRV-102', 'Sundarban Express', 'train', 'Dhaka to Khulna', 850.00, 120, 'active'),
('SRV-103', 'Biman Coastal Flight', 'air', 'Dhaka to Cox''s Bazar', 5500.00, 48, 'active'),
('SRV-104', 'Hanif AC Coach', 'bus', 'Dhaka to Sylhet', 900.00, 40, 'active');

-- Seed Manager Updates
INSERT IGNORE INTO `manager_updates` (`manager_name`, `manager_email`, `operation`, `booking_reference`, `priority`, `notes`) VALUES
('Karim Hasan', 'karim@example.com', 'booking-review', 'TB1002', 'high', 'Verified passenger seat allocation for Sundarban Express departure.');
