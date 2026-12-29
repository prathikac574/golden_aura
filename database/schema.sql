CREATE DATABASE IF NOT EXISTS golden_aura_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE golden_aura_db;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS room_inventory;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS rooms;

CREATE TABLE rooms (
  room_id INT AUTO_INCREMENT PRIMARY KEY,
  room_name VARCHAR(100) NOT NULL,
  room_type VARCHAR(50) NOT NULL,
  room_description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  has_private_pool TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE room_inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  room_number VARCHAR(10) NOT NULL UNIQUE,
  CONSTRAINT fk_inventory_room FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_ref VARCHAR(32) NOT NULL UNIQUE,
  user_id INT NULL,
  room_id INT NOT NULL,
  room_number VARCHAR(10) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'confirmed',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

CREATE TABLE IF NOT EXISTS sessions (
  id VARCHAR(128) NOT NULL PRIMARY KEY,
  session_data MEDIUMBLOB NOT NULL,
  last_activity INT UNSIGNED NOT NULL,
  INDEX idx_sessions_last_activity (last_activity)
);

INSERT INTO rooms (room_id, room_name, room_type, room_description, price, has_private_pool) VALUES
  (1, 'Standard Room', 'Standard', 'A warm and comfortable retreat with garden-facing windows and easy access to the main hotel spaces.', 4500.00, 0),
  (2, 'Deluxe Room', 'Deluxe', 'More generous space, softer detailing, and a calm layout suited to longer stays near the lake.', 7200.00, 0),
  (3, 'Premium Lake Room', 'Premium Lake View', 'A brighter room with elevated styling and direct lake-facing views for a more scenic stay.', 9800.00, 0),
  (4, 'Elite Pool Suite', 'Elite Suite', 'Our most exclusive suite category, featuring a private plunge pool and a secluded terrace for quiet luxury.', 18500.00, 1);

INSERT INTO users (id, full_name, email, username, password_hash) VALUES
  (1, 'Demo Guest', 'guest@goldenaura.com', 'guestdemo', '$2y$10$wTPVXt.dCbl91Iyz5/Hbuud6jUYcOs.jYp1vYuqHwNR5jV.ZiHNdu'),
  (2, 'Elite Guest', 'elite@goldenaura.com', 'eliteguest', '$2y$10$qfNr/v1U9GqfPt2uee8Wx.KtApQqyBTfdhQU7zQt9sEUCTZWZSh76'),
  (3, 'User Demo', 'user1234@goldenaura.com', 'user1234', '$2y$10$Uc3jQH1P7k9m2n4o6p8q0r2s4t6u8v0w2x4y6z8A0B2C4D6E8F0G');

INSERT INTO room_inventory (room_id, room_number) VALUES
  (1, '101'),
  (1, '102'),
  (1, '103'),
  (1, '104'),
  (1, '105'),
  (1, '106'),
  (1, '107'),
  (1, '108'),
  (1, '109'),
  (1, '110'),
  (1, '111'),
  (1, '112'),
  (1, '113'),
  (1, '114'),
  (1, '115'),
  (1, '116'),
  (1, '117'),
  (1, '118'),
  (1, '119'),
  (1, '120'),
  (1, '121'),
  (1, '122'),
  (1, '123'),
  (1, '124'),
  (2, '201'),
  (2, '202'),
  (2, '203'),
  (2, '204'),
  (2, '205'),
  (2, '206'),
  (2, '207'),
  (2, '208'),
  (2, '209'),
  (2, '210'),
  (2, '211'),
  (2, '212'),
  (2, '213'),
  (2, '214'),
  (3, '301'),
  (3, '302'),
  (3, '303'),
  (3, '304'),
  (3, '305'),
  (3, '306'),
  (3, '307'),
  (3, '308'),
  (4, '401'),
  (4, '402'),
  (4, '403'),
  (4, '404');
