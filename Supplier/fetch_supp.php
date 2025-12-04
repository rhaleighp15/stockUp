<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

// Create a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    echo json_encode(['message' => 'Connection failed: ' . $conn->connect_error]);
    exit();
}

// Check if user ID is set in sessio

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 
$size = isset($_GET['size']) ? (int)$_GET['size'] : 20;

// Validate page and size
if ($page < 1 || $size < 1) {
    echo json_encode(['message' => 'Invalid pagination parameters']);
    exit();
}

$offset = ($page - 1) * $size;

// Get total count of purchase orders for pagination
$totalSql = "SELECT COUNT(*) as total FROM purchase_orders";
$totalStmt = $conn->prepare($totalSql);
if (!$totalStmt) {
    echo json_encode(['message' => 'Failed to prepare total count statement: ' . $conn->error]);
    exit();
}

$totalStmt->execute();
$totalResult = $totalStmt->get_result();
$totalRow = $totalResult->fetch_assoc();
$totalOrders = (int)$totalRow['total'];

// Fetch purchase orders with pagination
$sql = "SELECT po_id, prod_ID, prod_name, cost_price, supplier_id, quantity_ordered, total_cost, Status 
        FROM purchase_orders 
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['message' => 'Failed to prepare purchase order fetch statement: ' . $conn->error]);
    exit();
}

$stmt->bind_param("ii", $size, $offset);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Return data as JSON
echo json_encode([
    'orders' => $orders,
    'total' => $totalOrders
]);

$stmt->close();
$totalStmt->close();
$conn->close();
?>
