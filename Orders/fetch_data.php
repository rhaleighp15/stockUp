<?php
session_start();

// Allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["message" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Pagination parameters
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$size = isset($_GET['size']) ? max(1, (int)$_GET['size']) : 20;
$offset = ($page - 1) * $size;

// Get total number of orders
$totalSql = "SELECT COUNT(*) AS total FROM orders";
$totalResult = $conn->query($totalSql);
$totalOrders = $totalResult->fetch_assoc()['total'];

// Fetch all orders
$orderSql = "SELECT o.userId, o.customerName, o.customerEmail, o.prod_name, 
                    o.order_ID, o.order_quantity, o.selling_price, p.available_stocks, 
                    (o.order_quantity * o.selling_price) AS total_amount
             FROM orders o
             JOIN products p ON o.prod_ID = p.prod_ID
             LIMIT ? OFFSET ?";
$orderStmt = $conn->prepare($orderSql);
$orderStmt->bind_param("ii", $size, $offset);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();

$orders = [];
while ($row = $orderResult->fetch_assoc()) {
    $orders[] = $row;
}

// Output as JSON
echo json_encode([
    "products" => $orders,
    "total" => $totalOrders,
]);

$conn->close();
?>
