<?php
header("Content-Type: application/json");
require "db.php";

$sql = "SELECT * FROM fabrics ORDER BY id DESC";
$result = $conn->query($sql);

$fabrics = [];

while ($row = $result->fetch_assoc()) {
    $fabrics[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $fabrics
]);
?>
