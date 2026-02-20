-- SQL schema for Infinity Bliss Events
CREATE DATABASE IF NOT EXISTS infinity_bliss CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE infinity_bliss;

-- users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- packages
CREATE TABLE IF NOT EXISTS packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price VARCHAR(64) DEFAULT '',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- events/bookings
CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  event_type VARCHAR(80) NOT NULL,
  date DATE NULL,
  guests INT NULL,
  package VARCHAR(100) NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- contacts (enquiries)
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(200),
  phone VARCHAR(50),
  event_type VARCHAR(100),
  event_date DATE NULL,
  guests INT NULL,
  package VARCHAR(100) NULL,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample packages
INSERT INTO packages (name,price,description) VALUES
('Silver','5000','Basic decoration and photographer'),
('Gold','12000','Advanced decoration, music & lighting'),
('Premium','20000','Custom theme, full coordination');
