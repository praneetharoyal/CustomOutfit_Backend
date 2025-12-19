<?php
header("Content-Type: application/json");
require_once "db.php";

// ---------- ADMIN CHECK ----------
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    echo json_encode([
        "status" => "error",
        "message" => "Access denied (Admin only)"
    ]);
    exit;
}

// ---------- ASSIGN VARIABLES (OPTIONAL FIELDS) ----------
$fabric_name     = $_POST['fabric_name'] ?? "";
$fabric_color    = $_POST['fabric_color'] ?? "";
$fabric_category = $_POST['fabric_category'] ?? "";
$price           = $_POST['price'] ?? "";

// ---------- VALIDATE IMAGE ----------
if (!isset($_FILES['fabric_image']) || $_FILES['fabric_image']['error'] != 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Fabric image is required"
    ]);
    exit;
}

// ---------- IMAGE UPLOAD ----------
$target_dir = "uploads/fabrics/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$filename = time() . "_" . basename($_FILES["fabric_image"]["name"]);
$target_file = $target_dir . $filename;

if (!move_uploaded_file($_FILES["fabric_image"]["tmp_name"], $target_file)) {
    echo json_encode([
        "status" => "error",
        "message" => "Image upload failed"
    ]);
    exit;
}

// ---------- INSERT INTO DATABASE ----------
$sql = "INSERT INTO fabrics (fabric_name, fabric_color, fabric_category, price, fabric_image)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $fabric_name, $fabric_color, $fabric_category, $price, $filename);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Fabric added successfully",
        "fabric" => [
            "id"              => $stmt->insert_id,
            "fabric_name"     => $fabric_name,
            "fabric_color"    => $fabric_color,
            "fabric_category" => $fabric_category,
            "price"           => $price,
            "fabric_image"    => $filename
        ]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database insert failed"
    ]);
}

$stmt->close();
$conn->close();
?>
