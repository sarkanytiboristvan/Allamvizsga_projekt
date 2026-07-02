CREATE DATABASE IF NOT EXISTS mozduljmegcsik
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mozduljmegcsik;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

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
