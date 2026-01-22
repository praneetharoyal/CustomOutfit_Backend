<?php
header("Content-Type: application/json");
require_once "db.php";

$id = $_POST['id'] ?? '';
if (empty($id)) {
    echo json_encode(["status" => "error", "message" => "ID is required"]);
    exit;
}

$cloth_name      = $_POST['cloth_name'] ?? null;
$cloth_color     = $_POST['cloth_color'] ?? null;
$available_sizes = $_POST['available_sizes'] ?? null;
$price           = $_POST['price'] ?? null;
$description     = $_POST['description'] ?? null;

$filename = null;
if (isset($_FILES['cloth_image']) && $_FILES['cloth_image']['error'] == 0) {
    $target_dir = "uploads/clothes/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $filename = time() . "_" . basename($_FILES["cloth_image"]["name"]);
    $target_file = $target_dir . $filename;

    if (!move_uploaded_file($_FILES["cloth_image"]["tmp_name"], $target_file)) {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit;
    }
}

$fields = [];
$params = [];
$types = "";

if ($cloth_name !== null) { $fields[] = "cloth_name = ?"; $params[] = $cloth_name; $types .= "s"; }
if ($cloth_color !== null) { $fields[] = "cloth_color = ?"; $params[] = $cloth_color; $types .= "s"; }
if ($available_sizes !== null) { $fields[] = "available_sizes = ?"; $params[] = $available_sizes; $types .= "s"; }
if ($price !== null) { $fields[] = "price = ?"; $params[] = $price; $types .= "s"; }
if ($description !== null) { $fields[] = "description = ?"; $params[] = $description; $types .= "s"; }
if ($filename !== null) { $fields[] = "cloth_image = ?"; $params[] = $filename; $types .= "s"; }

if (empty($fields)) {
    echo json_encode(["status" => "error", "message" => "No fields to update"]);
    exit;
}

$sql = "UPDATE clothes SET " . implode(", ", $fields) . " WHERE id = ?";
$params[] = $id;
$types .= "i";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Cloth updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database update failed: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
