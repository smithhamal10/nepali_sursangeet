CREATE DATABASE IF NOT EXISTS nepali_sursangeet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nepali_sursangeet;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 trial_started_at DATETIME NOT NULL,
 premium_until DATETIME NULL,
 session_token CHAR(64) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE songs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 artist VARCHAR(180) NOT NULL,
 album VARCHAR(180) NULL,
 genre VARCHAR(100) NULL,
 cover_path VARCHAR(255) NULL,
 audio_path VARCHAR(255) NOT NULL,
 duration_seconds INT UNSIGNED NULL,
 is_published TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE playlists (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(120) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE playlist_songs (
 playlist_id BIGINT UNSIGNED NOT NULL,
 song_id BIGINT UNSIGNED NOT NULL,
 added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (playlist_id, song_id),
 FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
 FOREIGN KEY (song_id) REFERENCES songs(id) ON DELETE CASCADE
);

CREATE INDEX idx_songs_search ON songs(title, artist);

CREATE TABLE payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 plan_code ENUM('monthly','six_months','yearly') NOT NULL,
 amount_npr INT UNSIGNED NOT NULL,
 method ENUM('khalti','esewa','bank') NOT NULL,
 status ENUM('initiated','pending','completed','failed','rejected') NOT NULL DEFAULT 'initiated',
 provider_ref VARCHAR(190) NULL,
 transaction_uuid VARCHAR(100) NOT NULL UNIQUE,
 receipt_path VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 verified_at DATETIME NULL,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
