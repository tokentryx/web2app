-- Web2App AI Lite — Database Schema v2
CREATE DATABASE IF NOT EXISTS web2app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web2app;

CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    plan        ENUM('free','pro') NOT NULL DEFAULT 'free',
    stripe_customer_id VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS apps (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    app_name     VARCHAR(150) NOT NULL,
    website_url  VARCHAR(2048) NOT NULL,
    package_name VARCHAR(255) NOT NULL,
    primary_color VARCHAR(10) NOT NULL DEFAULT '#2563EB',
    icon_path    VARCHAR(512) DEFAULT NULL,
    apk_path     VARCHAR(512) DEFAULT NULL,
    zip_path     VARCHAR(512) DEFAULT NULL,
    status       ENUM('pending','building','generated','failed') NOT NULL DEFAULT 'pending',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_apps_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS generation_log (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    app_id     INT UNSIGNED DEFAULT NULL,
    action     VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_date (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
