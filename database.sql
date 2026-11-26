CREATE DATABASE IF NOT EXISTS db_voting_kakang_senduk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_voting_kakang_senduk;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL UNIQUE,
 no_hp VARCHAR(20) NOT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kontestan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nomor_peserta VARCHAR(10) NOT NULL UNIQUE,
 nama VARCHAR(100) NOT NULL,
 kategori ENUM('Kakang','Senduk') NOT NULL,
 foto VARCHAR(255) DEFAULT NULL,
 asal_instansi VARCHAR(150) DEFAULT NULL,
 visi TEXT, misi TEXT, deskripsi TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS periode_voting (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_periode VARCHAR(100) NOT NULL,
 tanggal_mulai DATETIME NOT NULL,
 tanggal_selesai DATETIME NOT NULL,
 status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS voting (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT DEFAULT NULL,
 voter_token CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
 kontestan_id INT NOT NULL,
 kategori ENUM('Kakang','Senduk') NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_voting_kontestan (kontestan_id),
 KEY idx_voting_kategori (kategori),
 CONSTRAINT fk_voting_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_voting_kontestan FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Setelah mendaftar akun melalui halaman Daftar, jalankan:
-- UPDATE users SET role='admin' WHERE email='email-admin@contoh.com';
