-- ============================================================
-- Indu Printers Website - MySQL Database Schema
-- Database: indu_printers_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS `indu_printers_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `indu_printers_db`;

-- ------------------------------------------------------------
-- 1. Admins Table (Authentication & Role Management)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
    `last_login_at` DATETIME NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Admin Account (username: admin | password: admin123)
INSERT INTO `admins` (`name`, `username`, `email`, `password_hash`, `role`)
VALUES (
    'Indu Printers Admin',
    'admin',
    'indu.printersbkn@gmail.com',
    '$2y$10$H06RuwdY4hTEse8e8Ez94.1r0pzPhjx33j3tYFAkyvypDWcI4pamy',
    'super_admin'
)
ON DUPLICATE KEY UPDATE `username` = `username`;

-- ------------------------------------------------------------
-- 2. Inquiries Table (Customer Quote & Contact Requests)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `service` VARCHAR(120) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('new', 'in_progress', 'quoted', 'completed') NOT NULL DEFAULT 'new',
    `admin_notes` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_inquiries_status` (`status`),
    INDEX `idx_inquiries_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Services Table (Printing Services Catalog)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `description` TEXT NOT NULL,
    `icon_class` VARCHAR(80) NOT NULL DEFAULT 'fa-solid fa-print',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`title`, `slug`, `description`, `icon_class`, `sort_order`)
VALUES
    ('Business Cards', 'business-cards', 'Premium business cards printed with sharp colors, professional finishes, and durable materials.', 'fa-solid fa-address-card', 1),
    ('Brochures & Flyers', 'brochures-flyers', 'Eye-catching brochures and flyers designed to promote your business effectively.', 'fa-solid fa-file-lines', 2),
    ('School Diaries & Magazines', 'school-diaries-magazines', 'Custom-printed school diaries, academic planners, yearbooks, and institutional magazines with durable binding.', 'fa-solid fa-book-bookmark', 3),
    ('Publishing Solutions', 'publishing-solutions', 'High-quality commercial printing and precision binding for Books, Magazines, and Newspapers.', 'fa-solid fa-book-open', 4),
    ('Large Format Printing', 'large-format-printing', 'Posters, banners, signage, and exhibition graphics for maximum visibility.', 'fa-solid fa-panorama', 5),
    ('Packaging & Custom Branding', 'packaging-custom-branding', 'Custom printed packaging boxes, labels, and complete branding solutions tailored to your business identity.', 'fa-solid fa-box-open', 6)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
