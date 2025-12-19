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

// Delete cloth
$query = $conn->prepare("DELETE FROM clothes WHERE id = ?");
$query->bind_param("i", $id);

if ($query->execute()) {
    echo json_encode(["status" => "success", "message" => "Cloth deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Delete failed"]);
}
?>
