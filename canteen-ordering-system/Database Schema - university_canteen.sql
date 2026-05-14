-- Create Database
CREATE DATABASE IF NOT EXISTS university_canteen;
USE university_canteen;

-- Users Table (Main authentication)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'staff', 'admin') NOT NULL,
    is_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(64),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students Table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Canteens Table
CREATE TABLE canteens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(200),
    is_open BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Staff Table
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    canteen_id INT,
    phone VARCHAR(15),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE SET NULL
);

-- Menu Items Table (Display only items)
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    canteen_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    category VARCHAR(50),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE
);

-- Rice & Curry Options Table
CREATE TABLE rice_curry_options (
    id INT PRIMARY KEY AUTO_INCREMENT,
    canteen_id INT NOT NULL,
    curry_name VARCHAR(50) NOT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner') NOT NULL,
    available_date DATE NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    UNIQUE KEY unique_curry_meal (canteen_id, curry_name, meal_type, available_date)
);

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pin_number VARCHAR(4) NOT NULL,
    student_id INT NOT NULL,
    canteen_id INT NOT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner') NOT NULL,
    order_date DATE NOT NULL,
    order_time TIME NOT NULL,
    status ENUM('pending', 'collected', 'not_collected') DEFAULT 'pending',
    collected_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    INDEX idx_date_canteen (order_date, canteen_id),
    INDEX idx_pin_date (pin_number, order_date),
    INDEX idx_status (status)
);

-- Order Items Table (Selected curries with quantities)
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    curry_option_id INT NOT NULL,
    curry_name VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (curry_option_id) REFERENCES rice_curry_options(id) ON DELETE CASCADE
);

-- PIN Counter Table (To track daily PIN generation)
CREATE TABLE pin_counter (
    id INT PRIMARY KEY AUTO_INCREMENT,
    canteen_id INT NOT NULL,
    date DATE NOT NULL,
    last_pin INT DEFAULT 0,
    UNIQUE KEY unique_canteen_date (canteen_id, date),
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE
);

-- Insert Sample Canteens FIRST (before staff)
INSERT INTO canteens (name, location, is_open) VALUES
('Main Canteen', 'Near Library', TRUE),
('Faculty Canteen', 'Faculty of Science', TRUE),
('Sports Complex Canteen', 'Sports Complex', FALSE);

-- Insert Default Admin
INSERT INTO users (email, password, role, is_verified) 
VALUES ('admin@kln.ac.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', TRUE);
-- Password: admin123

-- Insert Test Staff User Account FIRST
INSERT INTO users (email, password, role, is_verified) 
VALUES ('staff0974@kln.ac.lk', '$2y$10$eHVLkPvH5m5W5c5L5C5c5uXN5N5N5N5N5N5N5N5N5N5N5N5N5N5N5', 'staff', TRUE);
-- Password: STF123

-- Then Insert Staff Record (user_id 2, canteen_id 1)
INSERT INTO staff (user_id, username, full_name, canteen_id) 
VALUES (2, 'staff0974', 'Test Staff Member', 1);

-- Update passwords to new hash
UPDATE users SET password = '$2y$10$v6rL77JMjR8K4mgYj/o9seJviWmoJ8wliMX4FTIgXOLuWBy2/RsTa' WHERE email = 'admin@kln.ac.lk';
UPDATE users SET password = '$2y$10$v6rL77JMjR8K4mgYj/o9seJviWmoJ8wliMX4FTIgXOLuWBy2/RsTa' WHERE email = 'staff0974@kln.ac.lk';

-- Insert Sample Menu Items (Display Only)
INSERT INTO menu_items (canteen_id, item_name, description, price, category) VALUES
(1, 'Chicken Fried Rice', 'Delicious fried rice with chicken', 250.00, 'Rice'),
(1, 'Vegetable Kottu', 'Spicy vegetable kottu roti', 200.00, 'Kottu'),
(1, 'Fish Bun', 'Fresh fish bun', 80.00, 'Snacks'),
(1, 'Chicken Roll', 'Spicy chicken roll', 100.00, 'Snacks'),
(1, 'Plain Tea', 'Hot Ceylon tea', 30.00, 'Beverages'),
(1, 'Coffee', 'Hot coffee', 50.00, 'Beverages');

-- Insert Sample Rice & Curry Options for Today
INSERT INTO rice_curry_options (canteen_id, curry_name, meal_type, available_date) VALUES
(1, 'Egg Curry', 'lunch', CURDATE()),
(1, 'Chicken Curry', 'lunch', CURDATE()),
(1, 'Fish Curry', 'lunch', CURDATE()),
(1, 'Dhal Curry', 'lunch', CURDATE()),
(1, 'Vegetable Curry', 'lunch', CURDATE()),
(1, 'Potato Curry', 'lunch', CURDATE());