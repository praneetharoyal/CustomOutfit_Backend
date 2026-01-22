<?php
require_once 'db.php';

$response = array("status" => "error", "data" => []);

$type = $_GET['type'] ?? '';

// 1. Regular Bookings (Ready Made)
$sql = "SELECT 
            b.id, 
            b.user_id, 
            u.username, 
            u.email, 
            u.phone,
            'Ready Made' as order_type,
            b.total_amount as price,
            b.status,
            b.order_date as created_at
        FROM bookings b 
        JOIN users u ON b.user_id = u.id";

if (!empty($type) && $type != 'all' && $type != 'custom') {
     $sql .= " WHERE b.booking_type = '$type'";
}

// 2. Custom Designs (Custom Strings)
$sql2 = "SELECT 
            d.id, 
            d.user_id, 
            u.username, 
            u.email, 
            u.phone,
            'Custom' as order_type,
            d.total_price as price,
            d.status,
            d.created_at
         FROM user_custom_designs d 
         JOIN users u ON d.user_id = u.id 
         WHERE d.status NOT IN ('In Cart')";

// Combine them
$finalSql = "($sql) UNION ALL ($sql2) ORDER BY created_at DESC";

$result = $conn->query($finalSql);

$bookings = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

$response["status"] = "success";
$response["data"] = $bookings;

echo json_encode($response);
?>
