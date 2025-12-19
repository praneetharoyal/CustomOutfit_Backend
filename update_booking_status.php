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
$user_id    = $data['user_id']    ?? '';
$booking_id = $data['booking_id'] ?? '';
$status     = $data['status']     ?? '';

// ----------- VALIDATE INPUT -----------
if (empty($user_id) || empty($booking_id) || empty($status)) {
    echo json_encode([
        "status" => "error",
        "message" => "user_id, booking_id and status are required",
        "received" => $data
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

// ----------- CHECK IF BOOKING EXISTS -----------
$check = $conn->prepare("
    SELECT id FROM book_clothes 
    WHERE id = ? AND user_id = ?
");
$check->bind_param("ii", $booking_id, $user_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Booking not found for this user"
    ]);
    $check->close();
    exit;
}
$check->close();

// ----------- UPDATE STATUS -----------
$update = $conn->prepare("
    UPDATE book_clothes 
    SET status = ? 
    WHERE id = ? AND user_id = ?
");
$update->bind_param("sii", $status, $booking_id, $user_id);

if ($update->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Booking status updated successfully",
        "booking_id" => $booking_id,
        "new_status" => $status
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update: " . $update->error
    ]);
}

$update->close();
$conn->close();
?>
