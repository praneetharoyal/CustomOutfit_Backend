<?php
require_once "db.php";

// 1. Ensure 'fabrics' table has exactly what's needed
// Requested: fabric_image, fabric_name, fabric_color, price, description
// We add 'description' if it doesn't exist.
$conn->query("ALTER TABLE fabrics ADD COLUMN IF NOT EXISTS description TEXT AFTER price");

// 2. Ensure 'clothes' table exists with requested fields
// Requested: cloth_image, cloth_name, cloth_color, available_sizes, price, description
$sql_clothes = "CREATE TABLE IF NOT EXISTS clothes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cloth_name VARCHAR(100) NOT NULL,
    cloth_color VARCHAR(100),
    available_sizes VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    cloth_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_clothes)) {
    echo "Clothes table verified/created.<br>";
}

echo "Database refinement complete.";
?>
