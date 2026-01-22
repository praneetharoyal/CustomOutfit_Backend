<?php
require_once 'db.php';

$response = array("status" => "error", "data" => null);

$user_id = $_GET['user_id'] ?? 0;

// 1. Categories (Hardcoded or Dynamic from Items/Fabrics)
// Let's make it dynamic from 'items' categories + 'Fabrics'
// Or just predefined for stability as per Android UI which might expect specific IDs.
// Android Model: id, name, image_url.
// Let's just fetch unique categories from 'items' table as a start.
$categories = [];
$sqlCat = "SELECT DISTINCT category FROM items";
$resCat = $conn->query($sqlCat);
$idCounter = 1;
if ($resCat) {
    while($row = $resCat->fetch_assoc()) {
        $categories[] = ["id" => $idCounter++, "name" => ucfirst($row['category']), "image_url" => ""]; 
    }
}
// Add 'Fabrics' as a category
$categories[] = ["id" => $idCounter++, "name" => "Fabrics", "image_url" => ""];

// 2. Products (Recent Items or Fabrics)
// Let's fetch recent 5 items
$products = [];
$sqlProd = "SELECT id, name, category as category_name, price, image FROM items ORDER BY id DESC LIMIT 5";
$resProd = $conn->query($sqlProd);
if ($resProd) {
    while($row = $resProd->fetch_assoc()) {
        $products[] = [
            "id" => $row['id'],
            "name" => $row['name'],
            "category_id" => 0, // Placeholder
            "price" => (double)$row['price'],
            "image_url" => $row['image'],
            "category_name" => $row['category_name']
        ];
    }
}

// 3. User's Recent Orders
$orders = [];
if ($user_id > 0) {
    $sqlOrd = "SELECT id, order_date, total_amount, quantity, status FROM bookings WHERE user_id = $user_id ORDER BY order_date DESC LIMIT 3";
    $resOrd = $conn->query($sqlOrd);
    if ($resOrd) {
        while($row = $resOrd->fetch_assoc()) {
            $orders[] = [
                "id" => $row['id'],
                "order_number" => "#" . str_pad($row['id'], 6, "0", STR_PAD_LEFT),
                "status" => $row['status'],
                "total_amount" => (double)$row['total_amount'],
                "item_count" => (int)$row['quantity'],
                "order_date" => date('d M Y', strtotime($row['order_date']))
            ];
        }
    }
}

$homeData = [
    "categories" => $categories,
    "products" => $products,
    "orders" => $orders
];

$response["status"] = "success";
$response["data"] = $homeData;

echo json_encode($response);
?>
