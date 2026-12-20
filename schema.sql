CREATE DATABASE IF NOT EXISTS klinik CHARACTER SET utf8mb4;
USE klinik;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE pets(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, species VARCHAR(40) NOT NULL, age_years DECIMAL(4,1) NULL,
  owner_name VARCHAR(100) NOT NULL, owner_phone VARCHAR(20) NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX(name), INDEX(owner_phone));
CREATE TABLE visits(id INT AUTO_INCREMENT PRIMARY KEY, pet_id INT NOT NULL, complaint TEXT NOT NULL, summary VARCHAR(300) NULL,
  urgency ENUM('rendah','sedang','darurat') NOT NULL DEFAULT 'sedang', urgency_source ENUM('ai','manual') NOT NULL DEFAULT 'manual',
  status ENUM('menunggu','diperiksa','selesai','batal') NOT NULL DEFAULT 'menunggu', arrived_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(pet_id) REFERENCES pets(id), INDEX(status,urgency,arrived_at));
