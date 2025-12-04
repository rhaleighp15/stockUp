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

// Get the page and size parameters, with defaults if not provided
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$size = isset($_GET['size']) ? (int)$_GET['size'] : 20;

// Calculate the offset
$offset = ($page - 1) * $size;

// Count the total number of products
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalRow = $totalResult->fetch_assoc();
$totalProducts = $totalRow['total'];

// Fetch products with pagination
$sql = "SELECT userId, prod_ID, prod_name, selling_price, cost_price, prod_quantity, available_stocks 
        FROM products 
        LIMIT $size OFFSET $offset";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['message' => 'Query failed: ' . $conn->error]);
    exit();
}

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row; // Add each product row to the array
}

// Respond with the paginated products and the total product count
echo json_encode([
    'products' => $products,
    'total' => $totalProducts // Return the total number of products
]);

$conn->close();
?>
