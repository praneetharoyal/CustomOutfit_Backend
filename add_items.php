<?php
require_once 'db.php';

$response = array("status" => "error", "message" => "Invalid request");
$upload_dir = "uploads/";
if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'] ?? '';
    $name = $_POST['name'] ?? '';
    $color = $_POST['color'] ?? '';
    $size = $_POST['size'] ?? '';
    $type = $_POST['type'] ?? '';
    $price = $_POST['price'] ?? '0';
    $description = $_POST['description'] ?? '';

    $image_url = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $file_name;
        }
    }

    if (!empty($name) && !empty($category)) {
        $stmt = $conn->prepare("INSERT INTO items (category, name, color, size, type, price, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $category, $name, $color, $size, $type, $price, $description, $image_url);

        if ($stmt->execute()) {
            $response["status"] = "success";
            $response["message"] = "Item added successfully";
        } else {
            $response["message"] = "Database error: " . $stmt->error;
        }
    } else {
        $response["message"] = "Name and Category required";
    }
}
echo json_encode($response);
?>
