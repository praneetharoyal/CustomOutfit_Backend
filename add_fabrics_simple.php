<?php
header("Content-Type: application/json");
require_once "db.php";

$fabric_name  = $_POST['fabric_name'] ?? "";
$description  = $_POST['fabric_color'] ?? ""; // coming as desc from Android
$price        = $_POST['price'] ?? "";
$discount     = $_POST['discount'] ?? 0;

// Validate required fields
if (empty($fabric_name) || empty($price)) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Image upload
$target_dir = "uploads/fabrics/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

if (!isset($_FILES["fabric_image"]) || $_FILES["fabric_image"]["error"] != 0) {
    echo json_encode(["status" => "error", "message" => "Image upload failed"]);
    exit;
}

$filename = time() . "_" . basename($_FILES["fabric_image"]["name"]);
move_uploaded_file($_FILES["fabric_image"]["tmp_name"], $target_dir . $filename);

// INSERT — exact DB order
$sql = "INSERT INTO fabrics 
(fabric_name, fabric_color, price, discount, description, fabric_image) 
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssdss", $fabric_name, $description, $price, $discount, $description, $filename);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Fabric added"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
