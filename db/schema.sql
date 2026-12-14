CREATE DATABASE IF NOT EXISTS language_portal2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE language_portal;
CREATE TABLE IF NOT EXISTS bookings (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 phone VARCHAR(20) NOT NULL,
 email VARCHAR(190) NOT NULL,
 course ENUM('Английский','Немецкий','Испанский','Французский') NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
