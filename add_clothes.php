<?php
header("Content-Type: application/json");
require_once "db.php";

// ---------- ADMIN CHECK ----------
session_start();
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
//     echo json_encode(["status" => "error", "message" => "Access denied"]);
//     exit;
// }

// ---------- ASSIGN VARIABLES ----------
$cloth_name      = $_POST['cloth_name'] ?? "";
$cloth_color     = $_POST['cloth_color'] ?? "";
$available_sizes = $_POST['available_sizes'] ?? "";
$price           = $_POST['price'] ?? "";
$description     = $_POST['description'] ?? "";

// ---------- VALIDATE IMAGE ----------
if (!isset($_FILES['cloth_image']) || $_FILES['cloth_image']['error'] != 0) {
    echo json_encode(["status" => "error", "message" => "Cloth image is required"]);
    exit;
}

// ---------- IMAGE UPLOAD ----------
$target_dir = "uploads/clothes/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

$filename = time() . "_" . basename($_FILES["cloth_image"]["name"]);
$target_file = $target_dir . $filename;

if (!move_uploaded_file($_FILES["cloth_image"]["tmp_name"], $target_file)) {
    echo json_encode(["status" => "error", "message" => "Image upload failed"]);
    exit;
}

// ---------- CREATE TABLE IF NOT EXISTS ----------
$conn->query("CREATE TABLE IF NOT EXISTS clothes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cloth_name VARCHAR(100) NOT NULL,
    cloth_color VARCHAR(100),
    available_sizes VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    cloth_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ---------- INSERT INTO DATABASE ----------
$sql = "INSERT INTO clothes (cloth_name, cloth_color, available_sizes, price, description, cloth_image) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $cloth_name, $cloth_color, $available_sizes, $price, $description, $filename);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Cloth added successfully",
        "id" => $stmt->insert_id
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Database insert failed: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
