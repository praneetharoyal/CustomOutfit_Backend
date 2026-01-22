<?php
header("Content-Type: application/json");
require_once 'db.php';

// Fetch only designs that have been 'Ordered' by ANY user.
// Selecting limited fields to respect privacy (no user_id or username).
$sql = "SELECT id, fabric_name, fabric_image, front_neck_name, front_neck_image, 
               back_neck_name, back_neck_image, sleeves_name, sleeves_image, 
               total_price, created_at 
        FROM user_custom_designs 
        WHERE status = 'Ordered' 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

$designs = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $designs[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $designs]);

$conn->close();
?>
