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

// ---------- GET FABRIC ID ----------
$id = $_POST['id'] ?? '';
if (empty($id)) {
    echo json_encode([
        "status" => "error",
        "message" => "Fabric ID is required"
    ]);
    exit;
}

// ---------- GET OPTIONAL FIELDS ----------
$fabric_name     = $_POST['fabric_name'] ?? null;
$fabric_color    = $_POST['fabric_color'] ?? null;
$fabric_category = $_POST['fabric_category'] ?? null;
$price           = $_POST['price'] ?? null;

// ---------- IMAGE UPLOAD ----------
$image_sql = "";
if (isset($_FILES['fabric_image']) && $_FILES['fabric_image']['error'] == 0) {
    $target_dir = "uploads/fabrics/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $filename = time() . "_" . basename($_FILES["fabric_image"]["name"]);
    $target_file = $target_dir . $filename;

    if (!move_uploaded_file($_FILES["fabric_image"]["tmp_name"], $target_file)) {
        echo json_encode([
            "status" => "error",
            "message" => "Image upload failed"
        ]);
        exit;
    }
    $image_sql = ", fabric_image = ?";
}

// ---------- BUILD UPDATE QUERY ----------
$fields = [];
$params = [];
$types = "";

// Only update fields if they are provided
if ($fabric_name !== null) { $fields[] = "fabric_name = ?"; $params[] = $fabric_name; $types .= "s"; }
if ($fabric_color !== null) { $fields[] = "fabric_color = ?"; $params[] = $fabric_color; $types .= "s"; }
if ($fabric_category !== null) { $fields[] = "fabric_category = ?"; $params[] = $fabric_category; $types .= "s"; }
if ($price !== null) { $fields[] = "price = ?"; $params[] = $price; $types .= "s"; }
if ($image_sql) { $fields[] = "fabric_image = ?"; $params[] = $filename; $types .= "s"; }

if (empty($fields)) {
    echo json_encode([
        "status" => "error",
        "message" => "No fields to update"
    ]);
    exit;
}

$sql = "UPDATE fabrics SET " . implode(", ", $fields) . " WHERE id = ?";
$params[] = $id;
$types .= "i";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Fabric updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database update failed"
    ]);
}

$stmt->close();
$conn->close();
?>
