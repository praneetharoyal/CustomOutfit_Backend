<?php
include "db.php";

// 1. Categories Table (for Popular Categories)
$sql_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_categories);

// 2. Products Table (for New Collection / Ready-made clothes)
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category_id INT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    description TEXT,
    image_url VARCHAR(255),
    stock_quantity INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
)";
$conn->query($sql_products);

// 3. Orders Table (Updated for more details)
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Processing', 'Delivered', 'Cancelled', 'Shipped') DEFAULT 'Processing',
    item_count INT DEFAULT 1,
    order_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
$conn->query($sql_orders);

// Insert Sample Categories if empty
$check_cats = $conn->query("SELECT id FROM categories LIMIT 1");
if ($check_cats->num_rows == 0) {
    $conn->query("INSERT INTO categories (name) VALUES 
        ('Kurtis'), ('Sarees'), ('Blouses'), ('Skirts'), 
        ('Co-ords'), ('Dresses'), ('Dupattas'), ('Kids')");
}

// Insert Sample Products if empty
$check_products = $conn->query("SELECT id FROM products LIMIT 1");
if ($check_products->num_rows == 0) {
    $conn->query("INSERT INTO products (name, category_id, price, image_url) VALUES 
        ('Designer Kurti', 1, 1599.00, 'sample_kurti.png'),
        ('Silk Saree', 2, 3198.00, 'sample_saree.png')");
}

// Insert Sample Orders for testing
$check_orders = $conn->query("SELECT id FROM orders LIMIT 1");
if ($check_orders->num_rows == 0) {
    // Note: Assuming user with ID 1 exists
    $conn->query("INSERT INTO orders (order_number, user_id, total_amount, status, item_count, order_date) VALUES 
        ('CFO123456', 1, 3198.00, 'Delivered', 2, '2023-07-15'),
        ('CFO789012', 1, 1599.00, 'Processing', 1, '2023-08-23')");
}

echo json_encode(["status" => "success", "message" => "Home screen database tables initialized"]);
?>
