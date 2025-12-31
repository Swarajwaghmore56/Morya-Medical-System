CREATE DATABASE medical_store;

USE medical_store;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT
);

-- Add one demo user (medical store login)
INSERT INTO users (username, password) VALUES ('medical1', '12345');

-- Add some demo products
INSERT INTO products (name, price, quantity) VALUES 
('Paracetamol', 20.00, 100),
('Amoxicillin', 50.00, 75),
('Cough Syrup', 80.00, 50);
