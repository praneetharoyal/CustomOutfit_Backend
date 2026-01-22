<?php
require_once 'db.php';

$response = array(
    "status" => "error",
    "totalRevenue" => 0,
    "totalOrders" => 0,
    "avgOrder" => 0,
    "customPercent" => 0,
    "salesPercent" => 0,
    "trendLabels" => [],
    "trendValues" => []
);

$type = $_GET['type'] ?? 'all'; // 'daily', 'weekly', 'monthly' support if needed, currently doing overall.

// 1. Total Revenue & Orders (Ready Made)
$sqlOverview = "SELECT COUNT(*) as count, SUM(total_amount) as revenue FROM bookings WHERE status != 'Cancelled'";
$resultOverview = $conn->query($sqlOverview);
$overview = $resultOverview->fetch_assoc();

$rev1 = (float)($overview['revenue'] ?? 0);
$cnt1 = (int)($overview['count'] ?? 0);

// 2. Total Revenue & Orders (Custom)
$sqlCustomStats = "SELECT COUNT(*) as count, SUM(total_price) as revenue FROM user_custom_designs WHERE status IN ('Ordered', 'Confirmed', 'Delivered')";
$resultCustomStats = $conn->query($sqlCustomStats);
$customStats = $resultCustomStats->fetch_assoc();

$rev2 = (float)($customStats['revenue'] ?? 0);
$cnt2 = (int)($customStats['count'] ?? 0);

// Totals
$totalRevenue = $rev1 + $rev2;
$totalOrders = $cnt1 + $cnt2;

// 3. Custom vs Ready Made Split
$customCount = $cnt2; // Directly from custom table
$customPercent = ($totalOrders > 0) ? ($customCount / $totalOrders) * 100 : 0;
$salesPercent = 100 - $customPercent;

// 4. AVG Order Value
$avgOrder = ($totalOrders > 0) ? $totalRevenue / $totalOrders : 0;

// 5. Trend (Last 7 Days)
$trendLabels = [];
$trendValues = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    
    // Count Regular
    $sqlTrend1 = "SELECT COUNT(*) as count FROM bookings WHERE DATE(order_date) = '$date'";
    $res1 = $conn->query($sqlTrend1);
    $val1 = (int)($res1->fetch_assoc()['count'] ?? 0);
    
    // Count Custom
    $sqlTrend2 = "SELECT COUNT(*) as count FROM user_custom_designs WHERE DATE(created_at) = '$date' AND status != 'In Cart'";
    $res2 = $conn->query($sqlTrend2);
    $val2 = (int)($res2->fetch_assoc()['count'] ?? 0);

    $trendLabels[] = date('D', strtotime($date)); // Mon, Tue...
    $trendValues[] = $val1 + $val2;
}

$response["status"] = "success";
$response["totalRevenue"] = $totalRevenue;
$response["totalOrders"] = $totalOrders;
$response["avgOrder"] = $avgOrder;
$response["customPercent"] = $customPercent;
$response["salesPercent"] = $salesPercent;
$response["trendLabels"] = $trendLabels;
$response["trendValues"] = $trendValues;

echo json_encode($response);
?>
