<?php
header("Content-Type: application/json");
include "db.php";

// Receive POST data
$username  = $_POST['username'] ?? '';
$email     = $_POST['email'] ?? '';
$phone     = $_POST['phone'] ?? '';
$password  = $_POST['password'] ?? '';   // plain password
$address   = $_POST['address'] ?? '';    // NEW FIELD
$user_type = $_POST['user_type'] ?? 'user';

// Check empty fields
if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($address) || empty($user_type)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit();
}

// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email format"]);
    exit();
}

// Phone validation (10 digits)
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo json_encode(["status" => "error", "message" => "Phone number must be 10 digits"]);
    exit();
}

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already exists"]);
    exit();
}

// Insert into database (plain password)
$query = $conn->prepare("
    INSERT INTO users (username, email, phone, password, address, user_type) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$query->bind_param("ssssss", $username, $email, $phone, $password, $address, $user_type);

if ($query->execute()) {
    echo json_encode(["status" => "success", "message" => "User registered successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed"]);
}
?>
