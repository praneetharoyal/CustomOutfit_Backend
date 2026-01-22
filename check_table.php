<?php
header("Content-Type: application/json");
require_once "db.php";

$table = "fabrics";
$result = $conn->query("DESCRIBE $table");

$columns = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row;
    }
    echo json_encode([
        "status" => "success",
        "table" => $table,
        "columns" => $columns
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Could not describe table $table: " . $conn->error
    ]);
}
$conn->close();
?>
