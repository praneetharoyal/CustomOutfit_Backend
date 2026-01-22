<?php
require_once 'db.php';

$response = array("status" => "error", "items" => []); // Changed key to 'items'

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'] ?? '';
    
    $sql = "SELECT * FROM items";
    if (!empty($category)) {
        $sql .= " WHERE category = '" . $conn->real_escape_string($category) . "'";
    }
    $sql .= " ORDER BY id DESC";

    $result = $conn->query($sql);

    $items = array();
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }

    $response["status"] = "success";
    $response["message"] = "Items fetched"; // Added message field if needed by gson
    $response["items"] = $items;
} else {
    $response["message"] = "POST method required";
}

echo json_encode($response);
?>
