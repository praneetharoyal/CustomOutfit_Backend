<?php
include 'db.php';

// Create table if not exists
$createSql = "CREATE TABLE IF NOT EXISTS design_assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    name VARCHAR(100) DEFAULT '',
    image_url VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) DEFAULT 0.00,
    description TEXT,
    colors VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($createSql) === TRUE) {
    echo "Table design_assets created or exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Add columns if they don't exist (in case table existed but old version)
// Checking columns is harder in pure SQL without procedure, but safe to try ALTER IGNORE or just catch error?
// MySQL doesn't support IF NOT EXISTS in ADD COLUMN easily in all versions.
// We can check information_schema.

function addColumnIfNotExists($conn, $table, $column, $definition) {
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE $table ADD COLUMN $column $definition";
        if ($conn->query($sql) === TRUE) {
            echo "Column $column added.<br>";
        } else {
            echo "Error adding $column: " . $conn->error . "<br>";
        }
    } else {
        echo "Column $column already exists.<br>";
    }
}

addColumnIfNotExists($conn, 'design_assets', 'description', 'TEXT');
addColumnIfNotExists($conn, 'design_assets', 'colors', 'VARCHAR(255)');

$conn->close();
?>
