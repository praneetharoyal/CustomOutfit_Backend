<?php
header("Content-Type: application/json");
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$user_id = $_POST['user_id'] ?? null;
$design_id = $_POST['design_id'] ?? null; // ID of the specific custom design to checkout

if (!$user_id || !$design_id) {
    echo json_encode(["status" => "error", "message" => "User ID and Design ID required"]);
    exit;
}

// Update the specific design's status from 'In Cart' to 'Ordered'
$sql = "UPDATE user_custom_designs SET status = 'Ordered', created_at = NOW() WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $design_id, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        // Optional: Also insert into 'bookings' table if you want to track it there as well for admin
        // But for now, user_custom_designs acts as the main order table for custom designs
        echo json_encode(["status" => "success", "message" => "Order verified and placed successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Order verification failed or order already placed"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
