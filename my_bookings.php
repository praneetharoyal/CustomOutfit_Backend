<?php
header("Content-Type: application/json");
require_once "db.php";

// ----------- GET USER ID ----------
$user_id = $_POST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

// ----------- CHECK IF USER EXISTS ----------
$user_check = $conn->prepare("SELECT id FROM users WHERE id = ?");
$user_check->bind_param("i", $user_id);
$user_check->execute();
$user_check->store_result();

if ($user_check->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid user ID"
    ]);
    $user_check->close();
    exit;
}
$user_check->close();


// ----------- FETCH READYMADE ORDERS (book_clothes) -----------

$readymade_sql = "
    SELECT id, user_id, cloth_id, quantity, size, color, price, status, created_at 
    FROM book_clothes
    WHERE user_id = ?
";

$stmt1 = $conn->prepare($readymade_sql);
$stmt1->bind_param("i", $user_id);
$stmt1->execute();
$readymade_result = $stmt1->get_result();

$orders = [];

while ($row = $readymade_result->fetch_assoc()) {
    $row['order_type'] = "readymade";
    $orders[] = $row;
}

$stmt1->close();


// ----------- FETCH CUSTOMIZED ORDERS (custom_orders) -----------

$custom_sql = "
    SELECT id, user_id, fabric_id, measurements, front_neck_image, back_neck_image, sleeves_image,
           quantity, size, color, skin_tone, sleeve_type, price, created_at
    FROM custom_orders
    WHERE user_id = ?
";

$stmt2 = $conn->prepare($custom_sql);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$custom_result = $stmt2->get_result();

while ($row = $custom_result->fetch_assoc()) {
    $row['order_type'] = "customized";
    $orders[] = $row;
}

$stmt2->close();


// ----------- SORT BOTH TYPES OF ORDERS BY DATE DESC -----------
usort($orders, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});


// ----------- RETURN RESPONSE -----------
echo json_encode([
    "status" => "success",
    "user_id" => $user_id,
    "orders" => $orders
], JSON_UNESCAPED_SLASHES);

$conn->close();

?>
