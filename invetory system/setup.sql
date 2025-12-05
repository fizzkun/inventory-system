-- Create the database
CREATE DATABASE IF NOT EXISTS coffee_shop_db;
USE coffee_shop_db;

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NOT NULL,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Create customers table
CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) DEFAULT 0,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES 
('Coffee', 'Premium coffee beans and espresso drinks'),
('Tea', 'Assorted tea selections'),
('Pastries', 'Fresh baked goods and pastries'),
('Snacks', 'Light snacks and sandwiches'),
('Beverages', 'Cold drinks and smoothies');

-- Insert sample products
INSERT INTO products (name, description, price, category_id, stock_quantity) VALUES 
('Espresso', 'Single shot of pure espresso', 2.50, 1, 50),
('Americano', 'Espresso with hot water', 3.00, 1, 45),
('Cappuccino', 'Espresso with steamed milk and foam', 4.00, 1, 40),
('Latte', 'Smooth espresso and steamed milk', 4.50, 1, 35),
('Iced Coffee', 'Chilled espresso coffee', 3.50, 1, 30),
('Green Tea', 'Fresh green tea', 2.50, 2, 25),
('Herbal Tea', 'Calming herbal blend', 2.50, 2, 20),
('Croissant', 'Buttery French croissant', 3.50, 3, 15),
('Blueberry Muffin', 'Fresh blueberry muffin', 4.00, 3, 12),
('Chicken Sandwich', 'Grilled chicken on fresh bread', 7.00, 4, 20),
('Iced Tea', 'Refreshing cold tea', 3.00, 5, 30),
('Smoothie', 'Banana and strawberry smoothie', 5.00, 5, 18);

-- Insert sample customers
INSERT INTO customers (name, email, phone, address) VALUES 
('John Smith', 'john@example.com', '555-0101', '123 Main St'),
('Sarah Johnson', 'sarah@example.com', '555-0102', '456 Oak Ave'),
('Michael Brown', 'michael@example.com', '555-0103', '789 Pine Rd'),
('Emily Davis', 'emily@example.com', '555-0104', '321 Elm St'),
('David Wilson', 'david@example.com', '555-0105', '654 Maple Dr');
