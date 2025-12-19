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

// Optional: delete image file from server
$sql_select = "SELECT fabric_image FROM fabrics WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
if ($row = $result->fetch_assoc()) {
    $image_path = "uploads/fabrics/" . $row['fabric_image'];
    if (file_exists($image_path)) unlink($image_path);
}
$stmt_select->close();

// ---------- DELETE FROM DB ----------
$sql = "DELETE FROM fabrics WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Fabric deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database delete failed"
    ]);
}

$stmt->close();
$conn->close();
?>
