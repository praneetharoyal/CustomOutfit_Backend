<?php
require_once 'db.php';

$response = array("status" => "error", "message" => "Invalid request");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    // Category is sent but id is unique primary key so strictly strictly not needed for delete, 
    // but can be used for double verification. Ignoring for now.

    if (!empty($id)) {
        $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $response["status"] = "success";
            $response["message"] = "Item deleted successfully";
        } else {
            $response["message"] = "Database error";
        }
    }
}
echo json_encode($response);
?>
