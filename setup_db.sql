-- MASTER DATABASE SETUP SCRIPT (Real-Time App Ready)
-- Run this in PHPMyAdmin to set up the DB and seed it with Data.

CREATE DATABASE IF NOT EXISTS custom_outfit_db;
USE custom_outfit_db;

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    user_type ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED ADMIN (User's Specific Credentials)
-- Email: praneetha123@gmail.com
-- Pass: 135
INSERT INTO users (username, email, phone, password, user_type) 
VALUES 
('Admin Praneetha', 'praneetha123@gmail.com', '9876543210', '135', 'admin') 
ON DUPLICATE KEY UPDATE password='135', user_type='admin';


-- 2. FABRICS TABLE
CREATE TABLE IF NOT EXISTS fabrics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fabric_name VARCHAR(100) NOT NULL,
    fabric_category VARCHAR(50), 
    fabric_color VARCHAR(50),    
    price DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    fabric_image VARCHAR(255),   
    stock_status ENUM('In Stock', 'Out of Stock') DEFAULT 'In Stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED FABRICS
INSERT INTO fabrics (fabric_name, fabric_category, fabric_color, price, fabric_image) VALUES
('Royal Silk', 'Silk', 'Rich Red texture', 1200.00, 'fabric_silk_red.jpg'),
('Organic Cotton', 'Cotton', 'Breathable White', 800.00, 'fabric_cotton_white.jpg'),
('Velvet Touch', 'Velvet', 'Royal Blue', 1500.00, 'fabric_velvet_blue.jpg'),
('Linen Breeze', 'Linen', 'Beige Natural', 950.00, 'fabric_linen_beige.jpg');


-- 3. ITEMS TABLE
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL, 
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50), 
    price DECIMAL(10,2) DEFAULT 0,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED ITEMS
INSERT INTO items (category, name, type, price, description, image) VALUES
('kurtis', 'Classic Anarkali', 'Anarkali', 2500.00, 'Flowy traditional style', 'kurti_anarkali.jpg'),
('kurtis', 'Straight Cut', 'Straight', 1800.00, 'Modern formal look', 'kurti_straight.jpg'),
('kurtis', 'A-Line Kurti', 'A-Line', 2100.00, 'Casual everyday wear', 'kurti_aline.jpg');

INSERT INTO items (category, name, price, image) VALUES
('front_neck', 'Round Neck', 0, 'neck_round.png'),
('front_neck', 'V-Neck', 0, 'neck_v.png'),
('front_neck', 'Boat Neck', 100, 'neck_boat.png'),
('back_neck', 'Deep U', 0, 'back_deep_u.png'),
('back_neck', 'Keyhole', 50, 'back_keyhole.png'),
('sleeves', 'Full Sleeves', 150, 'sleeve_full.png'),
('sleeves', '3/4 Sleeves', 0, 'sleeve_34.png'),
('sleeves', 'Sleeveless', 0, 'sleeve_none.png');


-- 4. BOOKINGS TABLE
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    booking_type ENUM('custom', 'ready_made') NOT NULL, 
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled', 'In Progress', 'Shipped') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) DEFAULT 0,
    quantity INT DEFAULT 1,
    fabric_id INT, 
    item_id INT,   
    front_neck_image VARCHAR(255),
    back_neck_image VARCHAR(255),
    sleeves_image VARCHAR(255),
    size VARCHAR(10),
    color VARCHAR(50), 
    skin_tone VARCHAR(20),
    sleeve_type VARCHAR(50),
    address TEXT,
    measurements JSON, 
    is_public TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
