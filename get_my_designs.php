<?php
header("Content-Type: application/json");
include 'db.php';

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User ID required"]);
    exit;
}

$sql = "SELECT id, fabric_name, fabric_image, front_neck_name, front_neck_image, 
               back_neck_name, back_neck_image, sleeves_name, sleeves_image, 
               total_price, status, created_at 
        FROM user_custom_designs 
        WHERE user_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$designs = [];
while ($row = $result->fetch_assoc()) {
    $designs[] = $row;
}

echo json_encode(["status" => "success", "data" => $designs]);

$stmt->close();
$conn->close();
?>
