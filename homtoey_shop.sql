DROP DATABASE IF EXISTS homtoey_shop;
CREATE DATABASE homtoey_shop;
USE homtoey_shop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(username,email,password,phone,role) VALUES
('admin','admin@homtoey.com','$2y$10$8V5HeC0IvtZ.gkqz0hZGHuG9PCa0I1wL5uD5kYhZnI7dPZqPwbOde','0812345678','admin');

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products(name,price,stock,category) VALUES
('บัวลอยไข่หวาน',50.00,20,'ของหวานไทย'),
('ขนมถ้วย',30.00,50,'ของหวานไทย');

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','shipped','completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id)
);

INSERT INTO orders(user_id,total,status) VALUES
(1,120.00,'pending');
