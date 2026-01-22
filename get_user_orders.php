<?php
require_once 'db.php';

$response = array("status" => "error", "data" => []);

$user_id = $_GET['user_id'] ?? '';

if (!empty($user_id)) {
    // JOIN to get names. 
    // If booking_type='custom', join fabrics. If 'ready_made' join items. 
    // COALESCE to get name from either.
    // Unified Query: Ready Made (bookings) UNION ALL Custom (user_custom_designs)
    // For Custom: item_name -> fabric_name (or 'Custom Design'), price -> total_price, quantity -> 1
    $sql = "
    SELECT 
        id, 
        user_id, 
        'ready_made' as order_type, 
        total_amount as price, 
        quantity, 
        status, 
        order_date as created_at
    FROM bookings 
    WHERE user_id = ?
    
    UNION ALL
    
    SELECT 
        id, 
        user_id, 
        'custom_order' as order_type, 
        total_price as price, 
        1 as quantity, 
        status, 
        created_at
    FROM user_custom_designs 
    WHERE user_id = ? AND status != 'In Cart'
    
    ORDER BY created_at DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Map Valid Status to Tracking Step (1-4)
            $status = $row['status'];
            $step = 1;
            if (stripos($status, 'Confirm') !== false) $step = 2;
            if (stripos($status, 'Ship') !== false) $step = 3;
            if (stripos($status, 'Deliver') !== false || stripos($status, 'Complet') !== false) $step = 4;
            if (stripos($status, 'Cancel') !== false) $step = 0; // Cancelled
            
            $row['tracking_step'] = $step;
            $orders[] = $row;
        }
    }
    
    $response["status"] = "success";
    $response["data"] = $orders;
} else {
    $response["message"] = "User ID required";
}

echo json_encode($response);
?>
