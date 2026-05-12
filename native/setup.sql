-- ============================================================
-- Setup database untuk PHP Native Management User
-- Jalankan: mysql -u root management_user < setup.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `management_user`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `management_user`;

-- ─── Tabel users ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)     NOT NULL,
    `username`   VARCHAR(50)      NOT NULL,
    `email`      VARCHAR(100)     NOT NULL,
    `password`   VARCHAR(255)     NOT NULL,
    `role`       ENUM('admin','user') NOT NULL DEFAULT 'user',
    `is_active`  TINYINT(1)       NOT NULL DEFAULT 1,
    `created_at` DATETIME         DEFAULT NULL,
    `updated_at` DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`),
    UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── Tabel employees ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `employees` (
    `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `employee_id` VARCHAR(20)      NOT NULL,
    `name`        VARCHAR(100)     NOT NULL,
    `gender`      ENUM('male','female') DEFAULT NULL,
    `birth_date`  DATE             DEFAULT NULL,
    `address`     TEXT             DEFAULT NULL,
    `phone`       VARCHAR(20)      DEFAULT NULL,
    `department`  VARCHAR(100)     DEFAULT NULL,
    `position`    VARCHAR(100)     DEFAULT NULL,
    `join_date`   DATE             DEFAULT NULL,
    `photo`       VARCHAR(255)     DEFAULT NULL,
    `created_at`  DATETIME         DEFAULT NULL,
    `updated_at`  DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_employee_id` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── Default admin user ───────────────────────────────────────
-- Password: admin123
INSERT IGNORE INTO `users` (`name`, `username`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`)
VALUES (
    'Administrator',
    'admin',
    'admin@example.com',
    '$2y$10$bclpm3F2dN2QtcwFqUefBOGdlxk9tkEiqVGrNCaybkZzEwc/wctem', -- admin123
    'admin',
    1,
    NOW(),
    NOW()
);
