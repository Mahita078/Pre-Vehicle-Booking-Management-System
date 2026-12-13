CREATE DATABASE IF NOT EXISTS pre_vehicle_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pre_vehicle_booking;
CREATE TABLE IF NOT EXISTS vehicles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 vehicle_type VARCHAR(40) NOT NULL,
 model_year SMALLINT NOT NULL,
 fuel_type VARCHAR(30) NOT NULL,
 price_per_day DECIMAL(10,2) NOT NULL,
 icon VARCHAR(20) DEFAULT '🚗',
 status ENUM('Available','Unavailable') DEFAULT 'Available',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 vehicle_id INT NOT NULL,
 customer_name VARCHAR(100) NOT NULL,
 phone VARCHAR(20) NOT NULL,
 email VARCHAR(150) NOT NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 pickup_location VARCHAR(200) NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 status ENUM('Pending','Approved','Rejected','Completed') DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_vehicle FOREIGN KEY(vehicle_id) REFERENCES vehicles(id)
);
INSERT INTO vehicles(name,vehicle_type,model_year,fuel_type,price_per_day,icon) VALUES
('Maruti Swift','Car',2024,'Petrol',1800,'🚗'),
('Hyundai Creta','SUV',2025,'Diesel',3200,'🚙'),
('Royal Enfield Classic 350','Bike',2024,'Petrol',900,'🏍️'),
('Tata Nexon EV','Car',2025,'Electric',2600,'🚘');
