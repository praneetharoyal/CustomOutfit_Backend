<?php
header("Content-Type: application/json");
require "db.php";

$sql = "SELECT * FROM clothes ORDER BY id DESC";
$result = $conn->query($sql);

$clothes = [];

while ($row = $result->fetch_assoc()) {
    $clothes[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $clothes
]);
?>
