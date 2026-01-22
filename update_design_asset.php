<?php
header("Content-Type: application/json");
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$id = $_POST['id'] ?? null;
$design_type = $_POST['design_type'] ?? null;
$sleeve_info = $_POST['sleeve_info'] ?? null;
$price = $_POST['price'] ?? 0.00;

if (!$id) {
    echo json_encode(["status" => "error", "message" => "ID required"]);
    exit;
}

$stmt = $conn->prepare("UPDATE design_assets SET design_type = ?, sleeve_info = ?, price = ? WHERE id = ?");
$stmt->bind_param("ssdi", $design_type, $sleeve_info, $price, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Asset updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
