<?php
session_start(); // 🔥 Start session for login
header("Content-Type: application/json");
include "db.php";

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Check empty fields
if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Email and password are required"]);
    exit();
}

// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email format"]);
    exit();
}

// Check user in database
$query = $conn->prepare("SELECT id, username, email, phone, user_type, password 
                         FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();

// If no user found
if ($result->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Email not found"]);
    exit();
}

$user = $result->fetch_assoc();

// Compare plain password
if ($password !== $user['password']) {
    echo json_encode(["status" => "error", "message" => "Incorrect password"]);
    exit();
}

/* -------------------------------------
   🔥 Save user details into SESSION
-------------------------------------- */
$_SESSION['user_id']   = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['email']     = $user['email'];
$_SESSION['phone']     = $user['phone'];
$_SESSION['role']      = $user['user_type'];  // important for admin
$_SESSION['logged_in'] = true;

// Success response
echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "user" => [
        "id"        => $user['id'],
        "username"  => $user['username'],
        "email"     => $user['email'],
        "phone"     => $user['phone'],
        "user_type" => $user['user_type']
    ],
    "session_started" => true
]);
?>
