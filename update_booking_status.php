<?php
header("Content-Type: application/json");
require_once "db.php";

// ----------- READ RAW JSON INPUT ONLY -----------
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validate JSON decode
if (!$data || !is_array($data)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON format"
    ]);
    exit;
}

// Extract values
$booking_id = $data['booking_id'] ?? '';
$status     = $data['status']     ?? '';
$table_type = $data['type']       ?? 'booking'; // 'booking' or 'custom' (default booking for fallback)

// ----------- VALIDATE INPUT -----------
if (empty($booking_id) || empty($status)) {
    echo json_encode([
        "status" => "error",
        "message" => "booking_id and status are required"
    ]);
    exit;
}

// Allowed status
$allowed_status = ["Pending", "Confirmed", "Delivered", "Cancelled"];
if (!in_array($status, $allowed_status)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid status value"
    ]);
    exit;
}

$tableName = ($table_type == 'custom' || $table_type == 'Custom') ? 'user_custom_designs' : 'bookings';

// ----------- UPDATE STATUS -----------
$sql = "UPDATE $tableName SET status = ? WHERE id = ?";
$update = $conn->prepare($sql);
$update->bind_param("si", $status, $booking_id);

if ($update->execute()) {
    if ($update->affected_rows > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Status updated successfully"
        ]);
    } else {
         echo json_encode([
            "status" => "error",
            "message" => "Order not found or status already same"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update: " . $update->error
    ]);
}

$update->close();
$conn->close();
?>
