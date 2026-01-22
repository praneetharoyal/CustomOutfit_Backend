<?php
header("Content-Type: application/json");
require_once 'db.php';

// 1. Regular Bookings (Ready Made)
$sql = "SELECT 
            b.id, 
            u.username, 
            'Ready Made' as order_type,
            b.order_date as created_at
        FROM bookings b 
        JOIN users u ON b.user_id = u.id";

// 2. Custom Designs (Custom)
$sql2 = "SELECT 
            d.id, 
            u.username, 
            'Custom' as order_type,
            d.created_at
         FROM user_custom_designs d 
         JOIN users u ON d.user_id = u.id 
         WHERE d.status NOT IN ('In Cart')";

// Combine and get top 10 recent
$finalSql = "($sql) UNION ALL ($sql2) ORDER BY created_at DESC LIMIT 10";

$result = $conn->query($finalSql);

$activities = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $desc = ($row['order_type'] == 'Custom') ? 
                "Booked Customs by " . $row['username'] : 
                "Booked Clothes by " . $row['username'];
                
        $activities[] = [
            "id" => $row['id'],
            "title" => "Order #" . $row['id'],
            "description" => $desc,
            "type" => $row['order_type'],
            "date" => $row['created_at']
        ];
    }
}

echo json_encode(["status" => "success", "data" => $activities]);

$conn->close();
?>
