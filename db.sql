CREATE DATABASE IF NOT EXISTS fruit_shop;
USE fruit_shop;

-- Users table (Req 4)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50),
    role VARCHAR(20)
);

-- Products table (Req 4 & 15)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    category VARCHAR(50),
    price DECIMAL(10,2),
    quantity INT
);

-- Insert 1 customer, 1 admin, and 2 fruits
INSERT INTO users (username, password, role) VALUES ('user', '123', 'customer'), ('admin', '123', 'admin');
INSERT INTO products (name, category, price, quantity) VALUES ('Apple', 'Fruit', 1.50, 10), ('Banana', 'Fruit', 0.80, 20);