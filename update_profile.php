<?php
header("Content-Type: application/json");
require "db.php";

// Check required: ID must be provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

$id = intval($_POST['id']);

// Allowed fields that can be updated (as per your table)
$allowed_fields = [
    "username",
    "email",
    "phone",
    "password",
    "user_type",
    "address"
];

// Build dynamic update query
$update_fields = [];
$values = [];
$types = "";

foreach ($allowed_fields as $field) {
    if (isset($_POST[$field]) && $_POST[$field] !== "") {

        // ❌ NO PASSWORD HASHING (saving plain text)
        $update_fields[] = "$field = ?";
        $values[] = trim($_POST[$field]);
        $types .= "s";
    }
}

// If no fields provided
if (empty($update_fields)) {
    echo json_encode([
        "status" => "error",
        "message" => "No fields to update"
    ]);
    exit;
}

// Add ID at end
$values[] = $id;
$types .= "i";

$sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$values);

// Execute update
if ($stmt->execute()) {

    // Fetch updated user data
    $fetch = $conn->prepare("SELECT id, username, email, phone,address, user_type, created_at FROM users WHERE id = ?");
    $fetch->bind_param("i", $id);
    $fetch->execute();
    $result = $fetch->get_result();
    $user = $result->fetch_assoc();

    echo json_encode([
        "status" => "success",
        "message" => "Profile updated successfully",
        "data" => $user
    ]);

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update profile"
    ]);
}

$stmt->close();
$conn->close();
?>
