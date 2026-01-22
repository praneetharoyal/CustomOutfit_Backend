<?php
header("Content-Type: application/json");
error_reporting(0);
ini_set('display_errors', 0);

include 'db.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Migrations should be handled in SQL scripts, not at runtime to avoid performance hits and errors.
// Columns design_type and sleeve_info are expected to exist in the design_assets table.

if (isset($_POST['category']) && isset($_FILES['image'])) {
    $category = $_POST['category'];
    $design_type = $_POST['design_type'] ?? ($_POST['name'] ?? '');
    $sleeve_info = $_POST['sleeve_info'] ?? ($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0.00;
    $colors = $_POST['colors'] ?? '';
    
    $target_dir = "uploads/designs/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO design_assets (category, design_type, sleeve_info, image_url, price, colors) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssds", $category, $design_type, $sleeve_info, $image_name, $price, $colors);

        if ($stmt->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'Design asset added successfully';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Database error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Failed to upload image';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Missing category or image. Received POST: ' . json_encode($_POST) . ' FILES: ' . json_encode($_FILES);
}

echo json_encode($response);
?>
