-- Additional Test Data for University Canteen System
-- Run this AFTER importing the main schema

USE university_canteen;

-- Add more sample students (password: student123 for all)
INSERT INTO users (email, password, role, is_verified) VALUES
('john@stu.kln.ac.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', TRUE),
('mary@stu.kln.ac.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', TRUE),
('peter@stu.kln.ac.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', TRUE);

INSERT INTO students (user_id, student_id, full_name, phone) VALUES
(3, 'S2023001', 'John Smith', '+94771234567'),
(4, 'S2023002', 'Mary Johnson', '+94772345678'),
(5, 'S2023003', 'Peter Williams', '+94773456789');

-- Add more canteen staff (password: staff123 for all)
INSERT INTO users (email, password, role, is_verified) VALUES
('staff001@kln.ac.lk', '$2y$10$eHVLkPvH5m5W5c5L5C5c5uXN5N5N5N5N5N5N5N5N5N5N5N5N5N5N5', 'staff', TRUE),
('staff002@kln.ac.lk', '$2y$10$eHVLkPvH5m5W5c5L5C5c5uXN5N5N5N5N5N5N5N5N5N5N5N5N5N5N5', 'staff', TRUE);

INSERT INTO staff (user_id, username, full_name, canteen_id, phone) VALUES
(6, 'staff001', 'David Brown', 2, '+94776543210'),
(7, 'staff002', 'Sarah Davis', 1, '+94777654321');

-- Add more menu items for different canteens
INSERT INTO menu_items (canteen_id, item_name, description, price, category) VALUES
-- Main Canteen (ID: 1)
(1, 'Egg Fried Rice', 'Fried rice with scrambled eggs', 180.00, 'Rice'),
(1, 'Mixed Fried Rice', 'Fried rice with chicken and vegetables', 280.00, 'Rice'),
(1, 'Chicken Kottu', 'Spicy chicken kottu roti', 250.00, 'Kottu'),
(1, 'Cheese Kottu', 'Kottu with melted cheese', 220.00, 'Kottu'),
(1, 'String Hoppers', 'Traditional string hoppers', 120.00, 'Breakfast'),
(1, 'Milk Tea', 'Hot Ceylon milk tea', 40.00, 'Beverages'),
(1, 'Milo', 'Hot chocolate milo', 60.00, 'Beverages'),
(1, 'Fresh Juice', 'Mixed fruit juice', 100.00, 'Beverages'),

-- Faculty Canteen (ID: 2)
(2, 'Vegetable Fried Rice', 'Healthy vegetable fried rice', 200.00, 'Rice'),
(2, 'Seafood Fried Rice', 'Fried rice with mixed seafood', 320.00, 'Rice'),
(2, 'Egg Roti', 'Roti with egg filling', 90.00, 'Snacks'),
(2, 'Chicken Submarine', 'Spicy chicken submarine', 180.00, 'Snacks'),
(2, 'Vegetable Sandwich', 'Fresh vegetable sandwich', 120.00, 'Snacks'),
(2, 'Iced Coffee', 'Cold iced coffee', 80.00, 'Beverages'),
(2, 'Lassi', 'Yogurt-based drink', 70.00, 'Beverages'),
(2, 'Wattalappam', 'Traditional dessert', 60.00, 'Desserts');

-- Add more rice & curry options for today
INSERT INTO rice_curry_options (canteen_id, curry_name, meal_type, available_date) VALUES
-- Main Canteen - Lunch
(1, 'Mutton Curry', 'lunch', CURDATE()),
(1, 'Prawn Curry', 'lunch', CURDATE()),
(1, 'Pumpkin Curry', 'lunch', CURDATE()),

-- Faculty Canteen - Lunch
(2, 'Chicken Curry', 'lunch', CURDATE()),
(2, 'Fish Curry', 'lunch', CURDATE()),
(2, 'Egg Curry', 'lunch', CURDATE()),
(2, 'Dhal Curry', 'lunch', CURDATE()),
(2, 'Mixed Vegetable Curry', 'lunch', CURDATE()),

-- Dinner options
(1, 'Chicken Curry', 'dinner', CURDATE()),
(1, 'Fish Curry', 'dinner', CURDATE()),
(1, 'Dhal Curry', 'dinner', CURDATE()),
(1, 'Potato Curry', 'dinner', CURDATE());

-- Sample Orders for Today (for testing staff dashboard)
-- Order 1: Student John's order
INSERT INTO orders (pin_number, student_id, canteen_id, meal_type, order_date, order_time, status) 
VALUES ('0001', 1, 1, 'lunch', CURDATE(), '11:30:00', 'pending');

INSERT INTO order_items (order_id, curry_option_id, curry_name, quantity) VALUES
(LAST_INSERT_ID(), 1, 'Egg Curry', 2),
(LAST_INSERT_ID(), 2, 'Chicken Curry', 1);

-- Order 2: Student Mary's order
INSERT INTO orders (pin_number, student_id, canteen_id, meal_type, order_date, order_time, status) 
VALUES ('0002', 2, 1, 'lunch', CURDATE(), '11:45:00', 'pending');

INSERT INTO order_items (order_id, curry_option_id, curry_name, quantity) VALUES
(LAST_INSERT_ID(), 3, 'Fish Curry', 1),
(LAST_INSERT_ID(), 5, 'Vegetable Curry', 2);

-- Order 3: Collected order (for testing)
INSERT INTO orders (pin_number, student_id, canteen_id, meal_type, order_date, order_time, status, collected_at) 
VALUES ('0003', 3, 1, 'lunch', CURDATE(), '12:00:00', 'collected', NOW());

INSERT INTO order_items (order_id, curry_option_id, curry_name, quantity) VALUES
(LAST_INSERT_ID(), 2, 'Chicken Curry', 2),
(LAST_INSERT_ID(), 4, 'Dhal Curry', 1);

-- Initialize PIN counters for today
INSERT INTO pin_counter (canteen_id, date, last_pin) VALUES
(1, CURDATE(), 3),
(2, CURDATE(), 0),
(3, CURDATE(), 0);

-- Sample orders from yesterday (to test cleanup)
INSERT INTO orders (pin_number, student_id, canteen_id, meal_type, order_date, order_time, status) 
VALUES 
('0001', 1, 1, 'lunch', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '11:30:00', 'not_collected'),
('0002', 2, 1, 'lunch', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '11:45:00', 'collected');

SELECT 'Test data inserted successfully!' as Status;