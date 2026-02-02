-- Database: `fms_db`

CREATE DATABASE IF NOT EXISTS `fms_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fms_db`;

-- Users Table (Admin and Passengers)
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Airports Table
CREATE TABLE `airports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(10) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Airlines Table
CREATE TABLE `airlines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `iata` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Flights Table
CREATE TABLE `flights` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `airline_id` int(11) NOT NULL,
  `flight_number` varchar(20) NOT NULL,
  `source_id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `price_economy` decimal(10,2) NOT NULL,
  `price_business` decimal(10,2) DEFAULT NULL,
  `status` enum('Scheduled','Delayed','Cancelled') DEFAULT 'Scheduled',
  `total_seats` int(11) NOT NULL DEFAULT 100,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`airline_id`) REFERENCES `airlines` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`source_id`) REFERENCES `airports` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`destination_id`) REFERENCES `airports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings Table
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `seat_class` enum('Economy','Business') DEFAULT 'Economy',
  `booking_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Booked','Cancelled') DEFAULT 'Booked',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`flight_id`) REFERENCES `flights` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Data: Airlines
INSERT INTO `airlines` (`name`) VALUES 
('Nepal Airlines'),
('Buddha Air'),
('Yeti Airlines'),
('Shree Airlines'),
('Himalaya Airlines');

-- Insert Data: Airports (Selected list)
INSERT INTO `airports` (`name`, `city`, `district`) VALUES
('Baitadi Airport', 'Patan', 'Baitadi'),
('Tribhuvan International Airport', 'Kathmandu', 'Kathmandu'),
('Bajhang Airport', 'Jaya Prithvi', 'Bajhang'),
('Bajura Airport', 'Bajura', 'Bajura'),
('Bhadrapur Airport', 'Bhadrapur', 'Jhapa'),
('Bharatpur Airport', 'Bharatpur', 'Chitwan'),
('Biratnagar Airport', 'Biratnagar', 'Morang'),
('Dang Airport', 'Tulsipur', 'Dang'),
('Dhangadhi Airport', 'Dhangadhi', 'Kailali'),
('Dolpa Airport', 'Juphal', 'Dolpa'),
('Pokhara International Airport', 'Pokhara', 'Kaski'),
('Janakpur Airport', 'Janakpur', 'Dhanusha'),
('Jomsom Airport', 'Jomsom', 'Mustang'),
('Nepalgunj Airport', 'Nepalgunj', 'Banke'),
('Simara Airport', 'Jitpur Simara', 'Bara'),
('Surkhet Airport', 'Birendranagar', 'Surkhet'),
('Tenzing-Hillary Airport', 'Lukla', 'Solukhumbu');

-- Insert standard user for testing (pass: user123)
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('testuser', 'test@fms.com', '$2y$10$8s52.g5.l5.5.5.5.5.5.5.5.5.5.5.5.5.5.5.5.5.5', 'user');
