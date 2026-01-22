<?php
require_once 'db.php';

$response = array("status" => "error", "message" => "Invalid request");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    // is_public can be 0 or 1.
    $is_public = isset($_POST['is_public']) ? (int)$_POST['is_public'] : 0; 
    
    if (!empty($order_id)) {
        $stmt = $conn->prepare("UPDATE bookings SET is_public = ? WHERE id = ?");
        $stmt->bind_param("ii", $is_public, $order_id);
        
        if ($stmt->execute()) {
            $response["status"] = "success";
            $response["message"] = "Privacy updated";
        } else {
            $response["message"] = "DB Error";
        }
    } else {
        $response["message"] = "Order ID required";
    }
}
echo json_encode($response);
?>
