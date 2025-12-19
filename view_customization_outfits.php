<?php
header("Content-Type: application/json");
require_once "db.php";

// Fetch all custom orders
$query = $conn->prepare("
    SELECT 
        id,
        user_id,
        fabric_id,
        measurements,
        front_neck_image,
        back_neck_image,
        sleeves_image,
        quantity,
        size,
        color,
        skin_tone,
        sleeve_type,
        price,
        created_at
    FROM custom_orders
    ORDER BY created_at DESC
");

$query->execute();
$result = $query->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

if (empty($orders)) {
    echo json_encode([
        "status" => "success",
        "message" => "No custom orders found",
        "data" => []
    ]);
    exit;
}

// Output
echo json_encode([
    "status" => "success",
    "message" => "Custom orders fetched successfully",
    "data" => $orders
]);

$conn->close();
?>
