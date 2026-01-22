<?php
header("Content-Type: application/json");
require_once "db.php";

// 1. Users Table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    user_type ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 2. Items Table (Kurtis, Necks, Sleeves, Body Stats etc)
$conn->query("CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    type VARCHAR(100),
    price DECIMAL(10,2) DEFAULT 0,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 3. Fabrics Table
$conn->query("CREATE TABLE IF NOT EXISTS fabrics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fabric_name VARCHAR(255) NOT NULL,
    fabric_color VARCHAR(255),
    fabric_category VARCHAR(100),
    price DECIMAL(10,2) DEFAULT 0,
    discount DECIMAL(5,2) DEFAULT 0,
    fabric_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 4. Fabric Variants Table
$conn->query("CREATE TABLE IF NOT EXISTS fabric_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fabric_id INT NOT NULL,
    color_name VARCHAR(100),
    variant_image VARCHAR(255),
    FOREIGN KEY (fabric_id) REFERENCES fabrics(id) ON DELETE CASCADE
)");

// 5. Custom Orders Table
$conn->query("CREATE TABLE IF NOT EXISTS custom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    fabric_id INT NOT NULL,
    measurements TEXT,
    front_neck_image VARCHAR(255),
    back_neck_image VARCHAR(255),
    sleeves_image VARCHAR(255),
    quantity INT DEFAULT 1,
    size VARCHAR(50),
    color VARCHAR(100),
    skin_tone VARCHAR(100),
    sleeve_type VARCHAR(100),
    price DECIMAL(10,2),
    address TEXT,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    is_public TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (fabric_id) REFERENCES fabrics(id)
)");

echo json_encode(["status" => "success", "message" => "Database schema initialized successfully"]);
?>
