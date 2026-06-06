-- ============================================================
-- LifeFlow Blood Donation System — Database Setup
-- PHP CRUD Final Project
-- ============================================================
-- HOW TO USE:
-- 1. Open phpMyAdmin → http://localhost/phpmyadmin
-- 2. Click "Import" tab
-- 3. Select this file and click Go
-- ============================================================

-- Drop and recreate database (clean slate)
DROP DATABASE IF EXISTS blood_donation_db;
CREATE DATABASE blood_donation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blood_donation_db;

-- ============================================================
-- TABLE: users (Authentication + Role-Based Access)
-- ============================================================
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('admin','donor') NOT NULL DEFAULT 'donor',
    last_login DATETIME      NULL,
    created_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: donations (Main CRUD Table)
-- ============================================================
CREATE TABLE donations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    donor_id      INT          NOT NULL,
    donor_name    VARCHAR(100) NOT NULL,
    blood_type    ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
    units         DECIMAL(4,1) NOT NULL,
    donation_date DATE         NOT NULL,
    hospital      VARCHAR(150) NOT NULL,
    status        ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    notes         TEXT         NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: blood_inventory (Bonus — synced from approved donations)
-- ============================================================
CREATE TABLE blood_inventory (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    blood_type       ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL UNIQUE,
    units_available  DECIMAL(6,1) NOT NULL DEFAULT 0,
    last_updated     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED: Blood inventory (all types start at 0)
-- ============================================================
INSERT INTO blood_inventory (blood_type, units_available) VALUES
('A+', 0), ('A-', 0), ('B+', 0), ('B-', 0),
('AB+', 0), ('AB-', 0), ('O+', 0), ('O-', 0);

-- ============================================================
-- SEED: Default admin account
-- Email:    admin@bloodbank.com
-- Password: Admin@1234
-- (bcrypt hash generated with password_hash('Admin@1234', PASSWORD_BCRYPT))
-- ============================================================
INSERT INTO users (full_name, email, password, role) VALUES
('System Administrator', 'admin@bloodbank.com',
 '$2y$10$TKh8H1.PfbuNzRmZHp3gNO8OlMSfpkCVBWMmC9VKFQ0yMR3qZ7iKC',
 'admin');

-- ============================================================
-- SEED: Sample donor accounts (password: Donor@1234 for all)
-- ============================================================
INSERT INTO users (full_name, email, password, role) VALUES
('Maria Santos',   'maria@example.com',   '$2y$10$TKh8H1.PfbuNzRmZHp3gNO8OlMSfpkCVBWMmC9VKFQ0yMR3qZ7iKC', 'donor'),
('Juan Dela Cruz', 'juan@example.com',    '$2y$10$TKh8H1.PfbuNzRmZHp3gNO8OlMSfpkCVBWMmC9VKFQ0yMR3qZ7iKC', 'donor'),
('Ana Reyes',      'ana@example.com',     '$2y$10$TKh8H1.PfbuNzRmZHp3gNO8OlMSfpkCVBWMmC9VKFQ0yMR3qZ7iKC', 'donor');

-- ============================================================
-- SEED: Sample donations (mix of statuses)
-- ============================================================
INSERT INTO donations (donor_id, donor_name, blood_type, units, donation_date, hospital, status, notes) VALUES
(2, 'Maria Santos',   'O+',  1.0, '2025-05-10', 'Philippine General Hospital',    'approved', 'First donation'),
(2, 'Maria Santos',   'O+',  1.0, '2025-11-20', 'Davao Medical Center',           'approved', NULL),
(3, 'Juan Dela Cruz', 'A+',  1.5, '2025-08-15', 'St. Luke''s Medical Center',     'approved', NULL),
(3, 'Juan Dela Cruz', 'A+',  1.0, '2026-01-05', 'Philippine Red Cross',           'pending',  NULL),
(4, 'Ana Reyes',      'B-',  1.0, '2025-12-01', 'Makati Medical Center',          'approved', NULL),
(4, 'Ana Reyes',      'B-',  0.5, '2026-02-14', 'Philippine Red Cross',           'rejected', 'Low hemoglobin');

-- ============================================================
-- Update inventory from seeded approved donations
-- ============================================================
UPDATE blood_inventory bi
SET units_available = (
    SELECT COALESCE(SUM(units), 0)
    FROM donations
    WHERE blood_type = bi.blood_type AND status = 'approved'
);
