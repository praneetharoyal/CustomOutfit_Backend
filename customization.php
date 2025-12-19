<?php
header("Content-Type: application/json");
require_once "db.php";

// ---------- USER ID FROM POST ----------
$user_id = $_POST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

// ---------- REQUIRED FIELDS ----------
$fabric_id = $_POST['fabric_id'] ?? '';
$measurements = $_POST['measurements'] ?? '';
$price = $_POST['price'] ?? '';

if (empty($fabric_id) || empty($measurements) || empty($price)) {
    echo json_encode([
        "status" => "error",
        "message" => "Fabric, Measurements, and Price are required"
    ]);
    exit;
}

// ---------- OPTIONAL FIELDS ----------
$quantity = $_POST['quantity'] ?? 1;
$size = $_POST['size'] ?? null;
$color = $_POST['color'] ?? null;
$skin_tone = $_POST['skin_tone'] ?? null;
$sleeve_type = $_POST['sleeve_type'] ?? null;
$address = $_POST['address'] ?? null; // <-- Added OPTIONAL ADDRESS

// ---------- IMAGE UPLOAD ----------
function upload_image($key, $folder = "uploads/custom_order/") {

    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] !== 0) {
        return null;
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION);
    $filename = time() . "_" . uniqid() . "." . $ext;

    $path = $folder . $filename;

    if (move_uploaded_file($_FILES[$key]["tmp_name"], $path)) {
        return $filename;
    }

    return null;
}

// Upload images
$front_neck_image = upload_image("front_neck_image");
$back_neck_image = upload_image("back_neck_image");
$sleeves_image = upload_image("sleeves_image");

// ---------- INSERT ----------
$sql = "INSERT INTO custom_orders
        (user_id, fabric_id, measurements, front_neck_image, back_neck_image, sleeves_image,
         quantity, size, color, skin_tone, sleeve_type, price, address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "iissssissssss",
    $user_id,
    $fabric_id,
    $measurements,
    $front_neck_image,
    $back_neck_image,
    $sleeves_image,
    $quantity,
    $size,
    $color,
    $skin_tone,
    $sleeve_type,
    $price,
    $address
);

// ---------- EXECUTE ----------
if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Custom outfit booked successfully",
        "order_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Insert failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
