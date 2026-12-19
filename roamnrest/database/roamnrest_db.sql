-- RoamNRest database (SAMPLE by Rakib's part; Arnob's final schema replaces this).
-- Column names follow the team Build Guide section 6.2 / Appendix A.
-- Demo password for all demo accounts: demo1234  (DEMO ONLY)
CREATE DATABASE IF NOT EXISTS roamnrest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roamnrest_db;
SET time_zone = '+06:00';
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS audit_logs, notifications, support_replies, support_tickets, payment_records, hotel_bookings, room_types, hotels, transport_booking_seats, transport_bookings, blocked_seats, transport_schedules, cities, provider_profiles, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
 user_id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 phone VARCHAR(20) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('traveller','provider','admin') NOT NULL, status ENUM('pending','active','blocked') NOT NULL DEFAULT 'active',
 gender ENUM('male','female','other') NULL, date_of_birth DATE NULL, nid VARCHAR(17) NULL UNIQUE,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE provider_profiles (
 provider_id INT PRIMARY KEY, business_name VARCHAR(150) NOT NULL, service_type ENUM('transport','hotel','both') NOT NULL,
 trade_licence_no VARCHAR(50) NULL, business_address VARCHAR(255) NULL, approval_note VARCHAR(500) NULL, approved_by INT NULL, approved_at DATETIME NULL,
 FOREIGN KEY (provider_id) REFERENCES users(user_id), FOREIGN KEY (approved_by) REFERENCES users(user_id)
) ENGINE=InnoDB;
CREATE TABLE cities (city_id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE, is_active TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE transport_schedules (
 schedule_id INT AUTO_INCREMENT PRIMARY KEY, provider_id INT NOT NULL, transport_type ENUM('bus','train','air') NOT NULL,
 operator_name VARCHAR(120) NOT NULL, vehicle_name VARCHAR(120) NULL, seat_class VARCHAR(50) NULL,
 source_city_id INT NOT NULL, destination_city_id INT NOT NULL, boarding_point VARCHAR(150) NULL,
 departure_time DATETIME NOT NULL, arrival_time DATETIME NOT NULL, price DECIMAL(10,2) NOT NULL, total_seats INT NOT NULL,
 status ENUM('active','cancelled') NOT NULL DEFAULT 'active', cancellation_reason VARCHAR(500) NULL, cancelled_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (provider_id) REFERENCES users(user_id), FOREIGN KEY (source_city_id) REFERENCES cities(city_id), FOREIGN KEY (destination_city_id) REFERENCES cities(city_id),
 INDEX idx_route (source_city_id, destination_city_id, departure_time), INDEX idx_provider (provider_id, status),
 CHECK (arrival_time > departure_time), CHECK (price > 0), CHECK (total_seats BETWEEN 1 AND 200), CHECK (source_city_id <> destination_city_id)
) ENGINE=InnoDB;
CREATE TABLE blocked_seats (
 schedule_id INT NOT NULL, seat_number INT NOT NULL, blocked_by INT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (schedule_id, seat_number), FOREIGN KEY (schedule_id) REFERENCES transport_schedules(schedule_id), FOREIGN KEY (blocked_by) REFERENCES users(user_id)
) ENGINE=InnoDB;
CREATE TABLE transport_bookings (
 booking_id INT AUTO_INCREMENT PRIMARY KEY, booking_code VARCHAR(20) NOT NULL UNIQUE, user_id INT NOT NULL, schedule_id INT NOT NULL,
 seat_count INT NOT NULL, unit_price DECIMAL(10,2) NOT NULL, total_amount DECIMAL(10,2) NOT NULL,
 status ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed', booked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 cancelled_at DATETIME NULL, cancelled_by INT NULL, cancellation_reason VARCHAR(500) NULL,
 FOREIGN KEY (user_id) REFERENCES users(user_id), FOREIGN KEY (schedule_id) REFERENCES transport_schedules(schedule_id), FOREIGN KEY (cancelled_by) REFERENCES users(user_id),
 INDEX idx_user (user_id, status), INDEX idx_schedule (schedule_id, status)
) ENGINE=InnoDB;
CREATE TABLE transport_booking_seats (
 booking_id INT NOT NULL, seat_number INT NOT NULL, PRIMARY KEY (booking_id, seat_number), FOREIGN KEY (booking_id) REFERENCES transport_bookings(booking_id)
) ENGINE=InnoDB;
CREATE TABLE hotels (
 hotel_id INT AUTO_INCREMENT PRIMARY KEY, provider_id INT NOT NULL, hotel_name VARCHAR(150) NOT NULL, city_id INT NOT NULL, address VARCHAR(255) NOT NULL,
 description TEXT NOT NULL, amenities VARCHAR(255) NULL, status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (provider_id) REFERENCES users(user_id), FOREIGN KEY (city_id) REFERENCES cities(city_id), INDEX idx_city (city_id, status)
) ENGINE=InnoDB;
CREATE TABLE room_types (
 room_type_id INT AUTO_INCREMENT PRIMARY KEY, hotel_id INT NOT NULL, room_name VARCHAR(100) NOT NULL, price_per_night DECIMAL(10,2) NOT NULL,
 total_rooms INT NOT NULL, max_guests INT NOT NULL, is_active TINYINT NOT NULL DEFAULT 1, FOREIGN KEY (hotel_id) REFERENCES hotels(hotel_id),
 CHECK (price_per_night > 0), CHECK (total_rooms BETWEEN 1 AND 500), CHECK (max_guests BETWEEN 1 AND 20)
) ENGINE=InnoDB;
CREATE TABLE hotel_bookings (
 booking_id INT AUTO_INCREMENT PRIMARY KEY, booking_code VARCHAR(20) NOT NULL UNIQUE, user_id INT NOT NULL, hotel_id INT NOT NULL, room_type_id INT NOT NULL,
 check_in DATE NOT NULL, check_out DATE NOT NULL, rooms_booked INT NOT NULL DEFAULT 1, guests INT NOT NULL DEFAULT 1,
 nightly_price DECIMAL(10,2) NOT NULL, total_amount DECIMAL(10,2) NOT NULL, status ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
 booked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, cancelled_at DATETIME NULL, cancelled_by INT NULL, cancellation_reason VARCHAR(500) NULL,
 FOREIGN KEY (user_id) REFERENCES users(user_id), FOREIGN KEY (hotel_id) REFERENCES hotels(hotel_id), FOREIGN KEY (room_type_id) REFERENCES room_types(room_type_id), FOREIGN KEY (cancelled_by) REFERENCES users(user_id),
 INDEX idx_overlap (room_type_id, status, check_in, check_out), CHECK (check_out > check_in), CHECK (rooms_booked >= 1)
) ENGINE=InnoDB;
CREATE TABLE payment_records (
 payment_id INT AUTO_INCREMENT PRIMARY KEY, transport_booking_id INT NULL UNIQUE, hotel_booking_id INT NULL UNIQUE, amount DECIMAL(10,2) NOT NULL,
 status ENUM('unpaid','paid','refund_due','refunded') NOT NULL DEFAULT 'unpaid', method ENUM('cash','bkash','bank','card','other') NULL,
 reference VARCHAR(100) NULL, paid_by INT NULL, paid_at DATETIME NULL, refunded_by INT NULL, refunded_at DATETIME NULL, note VARCHAR(500) NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (transport_booking_id) REFERENCES transport_bookings(booking_id), FOREIGN KEY (hotel_booking_id) REFERENCES hotel_bookings(booking_id),
 FOREIGN KEY (paid_by) REFERENCES users(user_id), FOREIGN KEY (refunded_by) REFERENCES users(user_id),
 CHECK ((transport_booking_id IS NULL) <> (hotel_booking_id IS NULL))
) ENGINE=InnoDB;
CREATE TABLE support_tickets (
 ticket_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, provider_id INT NULL, transport_booking_id INT NULL, hotel_booking_id INT NULL,
 category ENUM('complaint','feedback','general') NOT NULL, subject VARCHAR(150) NOT NULL, message TEXT NOT NULL, rating TINYINT NULL,
 status ENUM('open','resolved') NOT NULL DEFAULT 'open', created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(user_id), FOREIGN KEY (provider_id) REFERENCES users(user_id),
 FOREIGN KEY (transport_booking_id) REFERENCES transport_bookings(booking_id), FOREIGN KEY (hotel_booking_id) REFERENCES hotel_bookings(booking_id),
 CHECK (rating IS NULL OR rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;
CREATE TABLE support_replies (
 reply_id INT AUTO_INCREMENT PRIMARY KEY, ticket_id INT NOT NULL, user_id INT NOT NULL, message TEXT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (ticket_id) REFERENCES support_tickets(ticket_id), FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;
CREATE TABLE notifications (
 notification_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, type VARCHAR(50) NOT NULL, title VARCHAR(150) NOT NULL, message VARCHAR(500) NOT NULL,
 link VARCHAR(255) NULL, is_read TINYINT NOT NULL DEFAULT 0, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(user_id), INDEX idx_unread (user_id, is_read, created_at)
) ENGINE=InnoDB;
CREATE TABLE audit_logs (
 log_id INT AUTO_INCREMENT PRIMARY KEY, actor_id INT NOT NULL, action VARCHAR(80) NOT NULL, target_type VARCHAR(50) NOT NULL, target_id INT NOT NULL,
 details VARCHAR(500) NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (actor_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- ===== SEED (demo only; dates are relative to the import day) =====
SET @pw = '$2y$10$.bI84J94eFafaJYR0ntT7.hjJ56Xjl9T9vDTJnw0MsQ6uuUStZxW6';
INSERT INTO users (user_id,name,email,phone,password_hash,role,status,gender,date_of_birth,nid) VALUES
 (1,'Demo Admin','admin@roamnrest.test','01700000001',@pw,'admin','active',NULL,NULL,NULL),
 (2,'Demo Provider','provider@roamnrest.test','01700000002',@pw,'provider','active',NULL,NULL,NULL),
 (3,'Rakib Demo','traveller@roamnrest.test','01700000003',@pw,'traveller','active','male','2000-05-10','1234567890'),
 (4,'Pending Provider','pending@roamnrest.test','01700000004',@pw,'provider','pending',NULL,NULL,NULL),
 (5,'Second Traveller','traveller2@roamnrest.test','01700000005',@pw,'traveller','active','female','1999-03-21','1234567891');
INSERT INTO provider_profiles (provider_id,business_name,service_type,approved_by,approved_at) VALUES (2,'Demo Travels & Stay','both',1,NOW());
INSERT INTO provider_profiles (provider_id,business_name,service_type) VALUES (4,'Hill View Demo Tours','transport');
INSERT INTO cities (city_id,name) VALUES (1,'Dhaka'),(2,'Chattogram'),(3,'Cox''s Bazar'),(4,'Sylhet');
INSERT INTO transport_schedules (schedule_id,provider_id,transport_type,operator_name,vehicle_name,seat_class,source_city_id,destination_city_id,departure_time,arrival_time,price,total_seats,status,cancellation_reason,cancelled_at) VALUES
 (1,2,'bus','Demo Line','Demo Express AC','AC',1,3,TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 1 DAY),'07:00:00'),TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 1 DAY),'17:00:00'),1200,40,'active',NULL,NULL),
 (2,2,'train','Demo Rail','Demo Express','Snigdha',1,4,TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 2 DAY),'06:30:00'),TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 2 DAY),'13:00:00'),800,60,'active',NULL,NULL),
 (3,2,'bus','Demo Line','Demo Night Coach','Non-AC',1,2,TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 3 DAY),'07:00:00'),TIMESTAMP(DATE_SUB(CURDATE(),INTERVAL 3 DAY),'13:00:00'),600,40,'active',NULL,NULL),
 (4,2,'air','Demo Air','DA-101','Economy',1,4,TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 3 DAY),'09:00:00'),TIMESTAMP(DATE_ADD(CURDATE(),INTERVAL 3 DAY),'10:00:00'),5000,80,'cancelled','Aircraft maintenance',NOW());
INSERT INTO blocked_seats (schedule_id,seat_number,blocked_by) VALUES (1,1,2);
INSERT INTO hotels (hotel_id,provider_id,hotel_name,city_id,address,description,amenities) VALUES (1,2,'Sea Breeze Demo Resort',3,'Beach Road, Cox''s Bazar','Demo hotel for testing.','Wi-Fi, Breakfast, AC');
INSERT INTO room_types (room_type_id,hotel_id,room_name,price_per_night,total_rooms,max_guests) VALUES (1,1,'Deluxe Double',3500,5,2),(2,1,'Family Suite',6000,2,5);
INSERT INTO transport_bookings (booking_id,booking_code,user_id,schedule_id,seat_count,unit_price,total_amount,status,cancelled_at,cancelled_by,cancellation_reason) VALUES
 (1,'RNR-T-000001',3,1,2,1200,2400,'confirmed',NULL,NULL,NULL),
 (2,'RNR-T-000002',3,2,1,800,800,'confirmed',NULL,NULL,NULL),
 (3,'RNR-T-000003',3,4,1,5000,5000,'cancelled',NOW(),2,'Schedule cancelled by provider: Aircraft maintenance'),
 (4,'RNR-T-000004',5,3,1,600,600,'confirmed',NULL,NULL,NULL),
 (5,'RNR-T-000005',5,2,1,800,800,'cancelled',NOW(),5,'Change of plan');
INSERT INTO transport_booking_seats (booking_id,seat_number) VALUES (1,4),(1,5),(2,10),(3,12),(4,7),(5,11);
INSERT INTO hotel_bookings (booking_id,booking_code,user_id,hotel_id,room_type_id,check_in,check_out,rooms_booked,guests,nightly_price,total_amount,status) VALUES
 (1,'RNR-H-000001',3,1,1,DATE_ADD(CURDATE(),INTERVAL 5 DAY),DATE_ADD(CURDATE(),INTERVAL 7 DAY),1,2,3500,7000,'confirmed'),
 (2,'RNR-H-000002',5,1,2,DATE_SUB(CURDATE(),INTERVAL 10 DAY),DATE_SUB(CURDATE(),INTERVAL 8 DAY),1,3,6000,12000,'confirmed');
INSERT INTO payment_records (transport_booking_id,hotel_booking_id,amount,status,method,reference,paid_by,paid_at,refunded_by,refunded_at,note) VALUES
 (1,NULL,2400,'paid','bkash','BK8H2K9X',1,NOW(),NULL,NULL,NULL),
 (2,NULL,800,'unpaid',NULL,NULL,NULL,NULL,NULL,NULL,NULL),
 (3,NULL,5000,'refund_due','cash','CASH-0003',1,DATE_SUB(NOW(),INTERVAL 2 DAY),NULL,NULL,NULL),
 (4,NULL,600,'paid','cash','CASH-0004',1,DATE_SUB(NOW(),INTERVAL 4 DAY),NULL,NULL,NULL),
 (5,NULL,800,'refunded','bank','TRX-5521',1,DATE_SUB(NOW(),INTERVAL 3 DAY),1,DATE_SUB(NOW(),INTERVAL 1 DAY),'Refunded in full'),
 (NULL,1,7000,'unpaid',NULL,NULL,NULL,NULL,NULL,NULL,NULL),
 (NULL,2,12000,'paid','bank','TRX-9001',1,DATE_SUB(NOW(),INTERVAL 11 DAY),NULL,NULL,NULL);
INSERT INTO support_tickets (ticket_id,user_id,provider_id,transport_booking_id,category,subject,message) VALUES (1,3,2,1,'complaint','Bus pickup was late','The bus was 40 minutes late at the boarding point.');
INSERT INTO support_replies (ticket_id,user_id,message) VALUES (1,2,'Sorry about that. We are checking with the driver.');
INSERT INTO notifications (user_id,type,title,message,link) VALUES (3,'booking','Booking confirmed','Booking RNR-T-000001 is confirmed.','traveller_dashboard.php');
INSERT INTO audit_logs (actor_id,action,target_type,target_id,details) VALUES (1,'provider.approve','user',2,'Demo Travels & Stay approved'),(1,'payment.record','payment',1,'bkash BK8H2K9X');
