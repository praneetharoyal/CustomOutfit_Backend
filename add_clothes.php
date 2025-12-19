<?php
session_start();
header("Content-Type: application/json");
require "db.php";

// Only admin can add clothes
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Access denied. Only admin can add clothes."]);
    exit();
}

// Collect fields
$cloth_name      = trim($_POST['cloth_name'] ?? '');
$cloth_color     = trim($_POST['cloth_color'] ?? '');
$cloth_material  = trim($_POST['cloth_material'] ?? '');
$price           = trim($_POST['price'] ?? '');
$size            = trim($_POST['size'] ?? '');
$cloth_category  = trim($_POST['cloth_category'] ?? '');

// Validation for empty fields
if ($cloth_name === "" || $cloth_color === "" || $cloth_material === "" ||
    $price === "" || $size === "" || $cloth_category === "") {

    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit();
}

// Image validation
if (!isset($_FILES['cloth_image']) || $_FILES['cloth_image']['error'] !== 0) {
    echo json_encode(["status" => "error", "message" => "Please upload a cloth image"]);
    exit();
}

// Save image
$imageName = time() . "_" . basename($_FILES["cloth_image"]["name"]);
$targetPath = "uploads/" . $imageName;

if (!move_uploaded_file($_FILES["cloth_image"]["tmp_name"], $targetPath)) {
    echo json_encode(["status" => "error", "message" => "Failed to upload image"]);
    exit();
}

// Insert into DB
$sql = "INSERT INTO clothes 
        (cloth_name, cloth_color, cloth_material, price, size, cloth_category, cloth_image)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $cloth_name, $cloth_color, $cloth_material, $price, $size, $cloth_category, $imageName);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Cloth added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
