<?php
header("Content-Type: application/json");
include 'db.php';

$response = array();

if (isset($_GET['category']) && $_GET['category'] !== '') {
    $category = $_GET['category'];
    $stmt = $conn->prepare("SELECT * FROM design_assets WHERE category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
} else {
    // If no category, fetch ALL designs for admin
    $stmt = $conn->prepare("SELECT * FROM design_assets ORDER BY id DESC");
    $stmt->execute();
}

$result = $stmt->get_result();
$designs = array();
while ($row = $result->fetch_assoc()) {
    $designs[] = $row;
}

$response['status'] = 'success';
$response['data'] = $designs;

echo json_encode($response);
?>
