-- Contact List API Database Setup
-- Run this file in your MySQL/MariaDB to set up the database

CREATE DATABASE IF NOT EXISTS contact_list_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE contact_list_db;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(30),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data to test with
INSERT INTO contacts (first_name, last_name, email, phone, address) VALUES
('Maria', 'Santos', 'maria.santos@email.com', '+63 912 345 6789', 'Iligan City, Lanao del Norte'),
('Juan', 'dela Cruz', 'juan.delacruz@email.com', '+63 917 987 6543', 'Cagayan de Oro, Misamis Oriental'),
('Ana', 'Reyes', 'ana.reyes@email.com', '+63 922 111 2233', 'Davao City, Davao del Sur');
