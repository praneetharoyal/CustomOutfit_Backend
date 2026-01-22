<?php
require_once 'db.php';

// 1. Add Fake Orders (for Admin recent activity + Revenue)
$sqlOrders = "INSERT INTO bookings (user_id, total_amount, status, booking_type, order_date) VALUES 
(1, 1500.00, 'Pending', 'ready_made', NOW() - INTERVAL 2 HOUR),
(1, 2300.00, 'Confirmed', 'custom', NOW() - INTERVAL 1 DAY),
(1, 750.00, 'Delivered', 'ready_made', NOW() - INTERVAL 3 DAY),
(1, 4000.00, 'Cancelled', 'ready_made', NOW() - INTERVAL 5 DAY);";

if ($conn->query($sqlOrders) === TRUE) {
    echo "Fake Orders added.<br>";
} else {
    echo "Error adding orders: " . $conn->error . "<br>";
}

// 2. Add Fake Custom Designs (For Gallery and My Designs)
// We assume user_id 1 exists. If not, create a user first manually via app registration.
$sqlDesigns = "INSERT INTO user_custom_designs (user_id, fabric_name, fabric_image, front_neck_name, front_neck_image, back_neck_name, back_neck_image, sleeves_name, sleeves_image, total_price, status, created_at) VALUES 
(1, 'Red Silk', 'fabric1.jpg', 'V-Neck', 'design1.jpg', 'Round Cut', 'design2.jpg', 'Full Sleeves', 'design3.jpg', 3200.00, 'Ordered', NOW() - INTERVAL 2 HOUR),
(1, 'Blue Cotton', 'fabric2.jpg', 'Boat Neck', 'design4.jpg', 'Deep U', 'design5.jpg', 'Half Sleeves', 'design6.jpg', 1800.00, 'In Cart', NOW());";

if ($conn->query($sqlDesigns) === TRUE) {
    echo "Fake Custom Designs added.<br>";
} else {
    echo "Error adding designs: " . $conn->error . "<br>";
}

// 3. Add Fake Design Assets (For Customizer Tool)
$sqlAssets = "INSERT INTO design_assets (category, design_type, sleeve_info, image_url, price, colors) VALUES 
('front_neck', 'V-Neck Deep', '', 'default_neck.png', 150.00, ''), 
('back_neck', 'Square Cut', '', 'default_neck.png', 120.00, ''), 
('sleeves', 'Bell Sleeves', 'Full Length', 'default_sleeve.png', 200.00, '');";

if ($conn->query($sqlAssets) === TRUE) {
    echo "Fake Design Assets added.<br>";
} else {
    echo "Error adding assets: " . $conn->error . "<br>";
}

$conn->close();
?>
