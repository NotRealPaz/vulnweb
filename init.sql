CREATE DATABASE IF NOT EXISTS vulnerable_db;
USE vulnerable_db;

-- Users table with sensitive data
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    stock INT DEFAULT 0
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT,
    total_price DECIMAL(10, 2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert fake users
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@example.com', 'admin123', 'Admin User', 'admin'),
('john_doe', 'john@example.com', 'pass1234', 'John Doe', 'user'),
('jane_smith', 'jane@example.com', 'jane5678', 'Jane Smith', 'user'),
('bob_wilson', 'bob@example.com', 'bobpass99', 'Bob Wilson', 'user'),
('alice_brown', 'alice@example.com', 'alice2024', 'Alice Brown', 'moderator'),
('charlie_davis', 'charlie@example.com', 'charlie!23', 'Charlie Davis', 'user'),
('diana_evans', 'diana@example.com', 'diana777', 'Diana Evans', 'user'),
('frank_garcia', 'frank@example.com', 'frank456', 'Frank Garcia', 'user'),
('grace_harris', 'grace@example.com', 'grace999', 'Grace Harris', 'user'),
('henry_johnson', 'henry@example.com', 'henry321', 'Henry Johnson', 'user');

-- Insert fake products
INSERT INTO products (name, description, price, stock) VALUES
('Laptop Pro 15', 'High-performance laptop with 16GB RAM', 1299.99, 25),
('Wireless Mouse', 'Ergonomic wireless mouse with USB receiver', 29.99, 150),
('Mechanical Keyboard', 'RGB backlit mechanical gaming keyboard', 89.99, 75),
('USB-C Hub', '7-in-1 USB-C hub with HDMI and ethernet', 49.99, 100),
('External SSD 1TB', 'Portable solid state drive', 129.99, 50),
('Webcam HD', '1080p webcam with built-in microphone', 79.99, 60),
('Monitor 27"', '4K UHD monitor with IPS panel', 399.99, 30),
('Headphones Pro', 'Noise-cancelling over-ear headphones', 249.99, 45),
('Phone Stand', 'Adjustable aluminum phone stand', 19.99, 200),
('Cable Set', 'USB cable variety pack', 14.99, 300);

-- Insert fake orders
INSERT INTO orders (user_id, product_id, quantity, total_price) VALUES
(2, 1, 1, 1299.99),
(2, 2, 2, 59.98),
(3, 3, 1, 89.99),
(4, 5, 1, 129.99),
(5, 7, 1, 399.99),
(6, 2, 3, 89.97),
(7, 4, 2, 99.98),
(8, 6, 1, 79.99),
(9, 8, 1, 249.99),
(10, 9, 5, 99.95);