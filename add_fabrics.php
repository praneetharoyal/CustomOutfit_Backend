<?php
header("Content-Type: application/json");
error_reporting(0);
ini_set('display_errors', 0);

include 'db.php';

// Self-healing migration
$conn->query("ALTER TABLE fabrics ADD COLUMN IF NOT EXISTS description TEXT AFTER price");

$fabric_name  = $_POST['fabric_name'] ?? "";
$fabric_color = $_POST['fabric_color'] ?? "";
$price        = $_POST['price'] ?? "0";
$description  = $_POST['description'] ?? "";

if (!isset($_FILES['fabric_image'])) {
    echo json_encode(["status" => "error", "message" => "Fabric image is required. Received POST: " . json_encode($_POST)]);
    exit;
}

$target_dir = "uploads/fabrics/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

$filename = time() . "_" . basename($_FILES["fabric_image"]["name"]);
$target_file = $target_dir . $filename;

if (move_uploaded_file($_FILES["fabric_image"]["tmp_name"], $target_file)) {
    $sql = "INSERT INTO fabrics (fabric_name, fabric_color, price, fabric_image, description) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fabric_name, $fabric_color, $price, $filename, $description);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Fabric added successfully",
            "id" => $stmt->insert_id
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database insert failed: " . $conn->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Image upload failed"]);
}
$conn->close();
?>
