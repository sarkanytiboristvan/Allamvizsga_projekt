CREATE DATABASE IF NOT EXISTS mozduljmegcsik
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mozduljmegcsik;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    newsletter  TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login  TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS edzesek (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    datum           DATE NOT NULL,
    tipus           VARCHAR(100) NOT NULL,
    idotartam_perc  INT NOT NULL DEFAULT 0,
    intenzitas      TINYINT NOT NULL DEFAULT 5,
    bemelegites     TINYINT(1) NOT NULL DEFAULT 0,
    lehutes         TINYINT(1) NOT NULL DEFAULT 0,
    megjegyzes      TEXT,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_edzesek_user (user_id),
    INDEX idx_edzesek_user_datum (user_id, datum),
    CONSTRAINT fk_edzesek_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    message      VARCHAR(500) NOT NULL,
    icon         VARCHAR(20) DEFAULT '🔔',
    is_notified  TINYINT(1) NOT NULL DEFAULT 0,
    show_after   DATETIME DEFAULT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_notifications_user (user_id),
    INDEX idx_notifications_pending (user_id, is_notified, show_after),
    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
