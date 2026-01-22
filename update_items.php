<?php
header("Content-Type: application/json");
require "db.php";

$id          = $_POST['id'] ?? '';
$category    = $_POST['category'] ?? '';
$name        = $_POST['name'] ?? '';
$color       = $_POST['color'] ?? '';
$size        = $_POST['size'] ?? '';
$type        = $_POST['type'] ?? '';
$price       = $_POST['price'] ?? '0';
$description = $_POST['description'] ?? '';

if (empty($id) || empty($category) || empty($name)) {
    echo json_encode(["status" => "error", "message" => "ID, Category and Name are required"]);
    exit();
}

// Check existing item
$check = $conn->prepare("SELECT image FROM items WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$res = $check->get_result();
if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Item not found"]);
    exit();
}
$existingImage = $res->fetch_assoc()['image'];

$imageName = $existingImage;
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $imageName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetPath = "uploads/" . $imageName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);
}

$sql = "UPDATE items SET name = ?, category = ?, color = ?, size = ?, type = ?, price = ?, description = ?, image = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssi", $name, $category, $color, $size, $type, $price, $description, $imageName, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Item updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
