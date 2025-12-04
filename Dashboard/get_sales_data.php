<?php
include 'db.php'; // Include database connection

// Fetch weekly sales data
$weeklySalesQuery = "
    SELECT 
        CONCAT(YEAR(created_at), ' Week ', WEEK(created_at)) AS week, 
        SUM(total_amount) AS sales 
    FROM orders
    GROUP BY YEAR(created_at), WEEK(created_at) 
    ORDER BY YEAR(created_at) ASC, WEEK(created_at) ASC";
$weeklySalesResult = $conn->query($weeklySalesQuery);

$data = [];
$labels = [];

if ($weeklySalesResult && $weeklySalesResult->num_rows > 0) {
    while ($row = $weeklySalesResult->fetch_assoc()) {
        $labels[] = $row['week']; // Example: "2024 Week 46"
        $data[] = $row['sales'];
    }
}

echo json_encode([
    'labels' => $labels,
    'data' => $data,
]);
?>
