<?php
session_start();
header("Content-Type: application/json");
require "db.php";

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Access denied"]);
    exit();
}

$id = $_POST['id'] ?? '';

if ($id === "") {
    echo json_encode(["status" => "error", "message" => "Cloth ID is required"]);
    exit();
}

// 1️⃣ Fetch existing cloth
$sql = "SELECT * FROM clothes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Cloth not found"]);
    exit();
}

$cloth = $result->fetch_assoc();

// 2️⃣ Take new values if provided, else use old values
$cloth_name     = $_POST['cloth_name']     ?? $cloth['cloth_name'];
$cloth_color    = $_POST['cloth_color']    ?? $cloth['cloth_color'];
$cloth_material = $_POST['cloth_material'] ?? $cloth['cloth_material'];
$price          = $_POST['price']          ?? $cloth['price'];
$size           = $_POST['size']           ?? $cloth['size'];
$cloth_category = $_POST['cloth_category'] ?? $cloth['cloth_category'];

// 3️⃣ Handle image update (optional)
$imageName = $cloth['cloth_image']; // default old image

if (isset($_FILES['cloth_image']) && $_FILES['cloth_image']['error'] == 0) {
    $imageName = time() . "_" . basename($_FILES['cloth_image']['name']);
    $target = "uploads/" . $imageName;

    if (!move_uploaded_file($_FILES['cloth_image']['tmp_name'], $target)) {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit();
    }
}

// 4️⃣ Update database
$update_sql = "UPDATE clothes SET 
    cloth_name = ?, cloth_color = ?, cloth_material = ?, price = ?, 
    size = ?, cloth_category = ?, cloth_image = ?
    WHERE id = ?";

$update = $conn->prepare($update_sql);
$update->bind_param("sssssssi", 
    $cloth_name, 
    $cloth_color, 
    $cloth_material, 
    $price, 
    $size, 
    $cloth_category,
    $imageName,
    $id
);

if ($update->execute()) {
    echo json_encode(["status" => "success", "message" => "Cloth updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
