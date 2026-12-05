-- Jalankan satu kali pada database lama yang sudah memiliki tabel pendaftaran.
USE db_ppdb;

CREATE TABLE IF NOT EXISTS admin_users (
  id TINYINT UNSIGNED NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(254) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE pendaftaran
  ADD COLUMN status ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu' AFTER jurusan,
  ADD COLUMN verified_at DATETIME NULL AFTER status,
  ADD COLUMN verified_by TINYINT UNSIGNED NULL AFTER verified_at,
  ADD KEY idx_pendaftaran_status (status);

CREATE TABLE IF NOT EXISTS admin_notifications (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pendaftaran_id INT UNSIGNED NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  email_status ENUM('pending','sent','failed','disabled') NOT NULL DEFAULT 'pending',
  email_error VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_notifications_pendaftaran (pendaftaran_id),
  KEY idx_admin_notifications_unread (is_read, created_at),
  CONSTRAINT fk_admin_notifications_pendaftaran
    FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
