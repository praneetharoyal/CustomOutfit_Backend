<?php
header("Content-Type: application/json");
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$user_id = $_POST['user_id'] ?? null;
$fabric_name = $_POST['fabric_name'] ?? '';
$fabric_image = $_POST['fabric_image'] ?? '';
$front_neck_name = $_POST['front_neck_name'] ?? '';
$front_neck_image = $_POST['front_neck_image'] ?? '';
$back_neck_name = $_POST['back_neck_name'] ?? '';
$back_neck_image = $_POST['back_neck_image'] ?? '';
$sleeves_name = $_POST['sleeves_name'] ?? '';
$sleeves_image = $_POST['sleeves_image'] ?? '';
$total_price = $_POST['total_price'] ?? 0;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User ID is required"]);
    exit;
}

$sql = "INSERT INTO user_custom_designs 
        (user_id, fabric_name, fabric_image, front_neck_name, front_neck_image, back_neck_name, back_neck_image, sleeves_name, sleeves_image, total_price, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'In Cart')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issssssssd", $user_id, $fabric_name, $fabric_image, $front_neck_name, $front_neck_image, $back_neck_name, $back_neck_image, $sleeves_name, $sleeves_image, $total_price);

if ($stmt->execute()) {
    $insertedId = $conn->insert_id;
    echo json_encode([
        "status" => "success", 
        "message" => "Design added to cart successfully",
        "design_id" => $insertedId
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
