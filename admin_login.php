<?php
require_once 'db.php';

$response = array("status" => "error", "message" => "Invalid request");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, email, password, user_type, phone, address FROM users WHERE email = ? AND user_type = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if ($password === $user['password'] || password_verify($password, $user['password'])) {
                $response["status"] = "success";
                $response["message"] = "Admin Login successful";
                $response["user"] = $user; // Changed from 'data' to 'user'
            } else {
                $response["message"] = "Invalid password";
            }
        } else {
            $response["message"] = "Admin account not found";
        }
    }
}
echo json_encode($response);
?>
