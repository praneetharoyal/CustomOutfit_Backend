<?php
header("Content-Type: application/json");
require_once "db.php";

$response = [];

// 1. Update book_clothes table
$sql1 = "ALTER TABLE book_clothes MODIFY COLUMN status ENUM('Pending', 'Confirmed', 'Shipped', 'Out for Delivery', 'Completed', 'Delivered', 'Cancelled') DEFAULT 'Pending'";

if ($conn->query($sql1) === TRUE) {
    $response['book_clothes'] = "Successfully updated ENUM for book_clothes";
} else {
    $response['book_clothes'] = "Error updating book_clothes: " . $conn->error;
}

// 2. Update custom_orders table
$sql2 = "ALTER TABLE custom_orders MODIFY COLUMN status ENUM('Pending', 'Confirmed', 'Shipped', 'Out for Delivery', 'Completed', 'Delivered', 'Cancelled') DEFAULT 'Pending'";

if ($conn->query($sql2) === TRUE) {
    $response['custom_orders'] = "Successfully updated ENUM for custom_orders";
} else {
    $response['custom_orders'] = "Error updating custom_orders: " . $conn->error;
}

echo json_encode($response);
$conn->close();
?>
