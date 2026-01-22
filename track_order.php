<?php
require_once 'db.php';

$response = array("status" => "error", "data" => null);

$order_id = $_GET['order_id'] ?? '';

if (!empty($order_id)) {
    $sql = "SELECT 
                b.id,
                b.user_id,
                b.booking_type as order_type,
                b.total_amount as price,
                b.quantity,
                b.status,
                b.order_date as created_at,
                b.is_public,
                0 as tracking_step, 
                COALESCE(i.name, f.fabric_name, 'Custom Outfit') as item_name
            FROM bookings b
            LEFT JOIN items i ON b.item_id = i.id
            LEFT JOIN fabrics f ON b.fabric_id = f.id
            WHERE b.id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Tracking Step Logic
        $status = $row['status'];
        $step = 1;
        if (stripos($status, 'Confirm') !== false) $step = 2;
        if (stripos($status, 'Ship') !== false) $step = 3;
        if (stripos($status, 'Deliver') !== false || stripos($status, 'Complet') !== false) $step = 4;
        $row['tracking_step'] = $step;
        
        $response["status"] = "success";
        $response["data"] = $row;
    } else {
        $response["message"] = "Order not found";
    }
}

echo json_encode($response);
?>
