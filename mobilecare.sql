CREATE DATABASE IF NOT EXISTS mobilecare_pro;

USE mobilecare_pro;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(100) UNIQUE NOT NULL,
phone VARCHAR(20),
password VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NULL,
brand VARCHAR(50),
model VARCHAR(100),
issue VARCHAR(255),
booking_date DATE,
booking_time TIME,
image VARCHAR(255),
status VARCHAR(50) DEFAULT 'Received',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
phone VARCHAR(20),
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(255),
category VARCHAR(100),
price DECIMAL(10,2),
stock INT,
rating DECIMAL(2,1)
);

CREATE TABLE orders(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
total DECIMAL(10,2),
payment_method VARCHAR(50),
order_status VARCHAR(50) DEFAULT 'Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items(
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT,
product_id INT,
quantity INT,
price DECIMAL(10,2)
);

INSERT INTO products(name,category,price,stock,rating)
VALUES
('Samsung Display','Screens',7999,25,4.5),
('iPhone Battery','Batteries',3999,50,5.0),
('Charging Port','Ports',999,100,4.2);
