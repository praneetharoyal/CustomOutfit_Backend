<?php
header("Content-Type: application/json");
require_once "db.php";

// ---------- GET POST DATA ----------
$user_id  = $_POST['user_id'] ?? '';
$cloth_id = $_POST['cloth_id'] ?? '';
$price    = $_POST['price'] ?? '';
$quantity = $_POST['quantity'] ?? 1;
$size     = $_POST['size'] ?? null;
$color    = $_POST['color'] ?? null;
$address  = $_POST['address'] ?? null; // optional

// ---------- VALIDATE REQUIRED FIELDS ----------
if (empty($user_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

if (empty($cloth_id) || empty($price)) {
    echo json_encode([
        "status" => "error",
        "message" => "Cloth ID and price are required"
    ]);
    exit;
}

// ---------- CHECK IF USER EXISTS ----------
$user_check = $conn->prepare("SELECT id FROM users WHERE id = ?");
$user_check->bind_param("i", $user_id);
$user_check->execute();
$user_check->store_result();

if ($user_check->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid user ID"
    ]);
    $user_check->close();
    exit;
}
$user_check->close();

// ---------- CHECK IF CLOTH EXISTS ----------
$cloth_check = $conn->prepare("SELECT id FROM clothes WHERE id = ?");
$cloth_check->bind_param("i", $cloth_id);
$cloth_check->execute();
$cloth_check->store_result();

if ($cloth_check->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid cloth ID"
    ]);
    $cloth_check->close();
    exit;
}
$cloth_check->close();

// ---------- INSERT INTO book_clothes ----------
$sql = "INSERT INTO book_clothes 
        (user_id, cloth_id, quantity, size, color, price, address) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "iiissss",
    $user_id,
    $cloth_id,
    $quantity,
    $size,
    $color,
    $price,
    $address
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Cloth booked successfully",
        "order_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database insert failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
