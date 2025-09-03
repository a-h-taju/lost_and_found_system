CREATE DATABASE lost_and_found_system;


CREATE TABLE reports (
   id INT AUTO_INCREMENT PRIMARY KEY,
   item_name VARCHAR(100),
   item_description TEXT,
   locationName VARCHAR(100),
   report_date DATE,
   status VARCHAR(20),
   reporter_name VARCHAR(100),
   reporter_email VARCHAR(100),
   reporter_phone VARCHAR(20)
);





CREATE TABLE users (
   id INT AUTO_INCREMENT PRIMARY KEY,
   name VARCHAR(100) NOT NULL,
   email VARCHAR(100) UNIQUE NOT NULL,
   password VARCHAR(255) NOT NULL,
   phone VARCHAR(20),
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);