-- ================================================
-- setup.sql
-- Run this ONCE to set up your database.
-- In phpMyAdmin: click SQL tab, paste & run.
-- In terminal: mysql -u root -p < setup.sql
-- ================================================

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS ice_department
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ice_department;

-- 2. Create contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name         VARCHAR(150)  NOT NULL,
    email        VARCHAR(200)  NOT NULL,
    phone        VARCHAR(30)   DEFAULT NULL,
    subject      VARCHAR(100)  NOT NULL,
    message      TEXT          NOT NULL,
    is_read      TINYINT(1)    NOT NULL DEFAULT 0,
    ip_address   VARCHAR(45)   DEFAULT NULL,
    submitted_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_email     (email),
    INDEX idx_subject   (subject),
    INDEX idx_is_read   (is_read),
    INDEX idx_submitted (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ✅ Done! Delete this file from your server after running it.
