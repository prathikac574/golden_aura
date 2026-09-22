CREATE DATABASE golden_aura_db;
USE golden_aura_db;

CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(100),
    room_type VARCHAR(50),
    price DECIMAL(10,2)
);

CREATE TABLE room_inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10),
    room_type VARCHAR(50)
);

CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(50),
    room_id INT,
    room_number VARCHAR(10),
    guest_name VARCHAR(100),
    email VARCHAR(100),
    check_in DATE,
    check_out DATE,
    total_price DECIMAL(10,2),
    status VARCHAR(20)
);

INSERT INTO rooms VALUES
(1,'Standard Room','Standard',4500),
(2,'Deluxe Room','Deluxe',7500);

INSERT INTO room_inventory VALUES
(1,'101','Standard'),
(2,'102','Standard'),
(3,'201','Deluxe');
