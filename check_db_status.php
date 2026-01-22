<?php
require_once 'db.php';

$tables = ['users', 'fabrics', 'items', 'bookings'];
$status = [];
$all_good = true;

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

foreach ($tables as $table) {
    $check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($check->num_rows > 0) {
        $status[$table] = "EXISTS";
        // Optional: Check column count or specific columns
    } else {
        $status[$table] = "MISSING";
        $all_good = false;
    }
}

// Check if Admin exists
$adminCheck = $conn->query("SELECT * FROM users WHERE user_type='admin'");
$adminStatus = ($adminCheck->num_rows > 0) ? "FOUND" : "NOT FOUND (Run setup logic)";

echo json_encode([
    "db_connection" => "SUCCESS",
    "tables" => $status,
    "admin_account" => $adminStatus,
    "overall_status" => $all_good ? "READY" : "INCOMPLETE"
]);
?>
