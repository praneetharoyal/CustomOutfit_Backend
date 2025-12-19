<?php
header("Content-Type: application/json");
require_once "db.php";

// Fetch all bookings
$query = $conn->prepare("
    SELECT 
        id, 
        user_id,
        cloth_id, 
        quantity, 
        size, 
        color, 
        price, 
        status, 
        created_at
    FROM book_clothes
    ORDER BY created_at DESC
");

$query->execute();
$result = $query->get_result();

$bookings = [];

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

if (empty($bookings)) {
    echo json_encode([
        "status" => "success",
        "message" => "No bookings found",
        "data" => []
    ]);
    exit;
}

// Output
echo json_encode([
    "status" => "success",
    "message" => "Bookings fetched successfully",
    "data" => $bookings
]);

$conn->close();
?>
