CREATE DATABASE IF NOT EXISTS db_mahasiswa_xor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mahasiswa_xor;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim TEXT NOT NULL,
  nama TEXT NOT NULL,
  alamat TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun demo: username admin, password admin123
INSERT INTO users (username, password) VALUES
('admin', '$2y$12$8lH3GCnEMuakalRkDQX24u4Zb5biOHNrGofK/2fq.PX3qIJHlXJ7m')
ON DUPLICATE KEY UPDATE username = VALUES(username);
