<?php
// Log the start of the script for debugging
error_log("save_orders.php script started");

// Set up error reporting for debugging
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die(json_encode(["message" => "Connection failed: " . $conn->connect_error]));
}

// Get input data
$data = json_decode(file_get_contents("php://input"), true);

// Log the incoming data
error_log("Incoming Data: " . json_encode($data));

session_start(); 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    error_log("User not logged in");
    echo json_encode(['message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];
error_log("User ID: " . $userId);

// Check if required fields are present
if (!isset($data['customerName']) || !isset($data['customerEmail']) || !isset($data['orders'])) {
    error_log("Missing required fields: customerName, customerEmail, or orders.");
    echo json_encode(["message" => "Missing required fields."]);
    exit;
}

// Sanitize inputs
$customerName = $conn->real_escape_string($data['customerName']);
$customerEmail = $conn->real_escape_string($data['customerEmail']);
$orders = $data['orders'];

// Start transaction
$conn->begin_transaction();

try {
    // Insert order and customer details
    foreach ($orders as $order) {
        // Log each order for debugging
        error_log("Order Data: " . json_encode($order));

        // Validate fields
        if (!isset($order['prodId'], $order['productName'], $order['orderQuantity'], $order['sellingPrice'])) {
            error_log("Order is missing required fields: " . json_encode($order));
            throw new Exception("Order is missing required fields.");
        }

        // Extract and sanitize order fields
        $prodId = $conn->real_escape_string($order['prodId']);
        $prodName = $conn->real_escape_string($order['productName']);
        $orderQuantity = (float) $order['orderQuantity'];
        $sellingPrice = (float) $order['sellingPrice'];
        $totalAmount = $orderQuantity * $sellingPrice;

        // Check available stock for the product from the products table
        $query = "SELECT available_stocks FROM products WHERE prod_ID = ?";
        $stmt = $conn->prepare($query);
        if ($stmt === false) {
            error_log("Prepare statement failed: " . $conn->error);
            throw new Exception("Prepare statement failed: " . $conn->error);
        }
        
        $stmt->bind_param("i", $prodId);
        $stmt->execute();
        $stmt->bind_result($availableStock);
        $stmt->fetch();
        $stmt->close();

        if ($availableStock === null) {
            error_log("Product not found with ID: " . $prodId);
            throw new Exception("Product not found.");
        }

        // Check if sufficient stock is available
        if ($availableStock < $orderQuantity) {
            error_log("Insufficient stock for product: " . $prodId . ", Available: " . $availableStock . ", Ordered: " . $orderQuantity);
            throw new Exception("Insufficient stock for product: " . $prodId);
        }

        // Insert into orders table with available stock as the order_stocks
        $stmt = $conn->prepare(
            "INSERT INTO orders (customerName, customerEmail, userId, prod_ID, prod_name, order_quantity, selling_price, total_amount, order_stocks) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($stmt === false) {
            error_log("Prepare statement failed: " . $conn->error);
            throw new Exception("Prepare statement failed: " . $conn->error);
        }

        // Insert the available stock into the order_stocks column
        $stmt->bind_param("ssiisddds", $customerName, $customerEmail, $userId, $prodId, $prodName, $orderQuantity, $sellingPrice, $totalAmount, $availableStock);
        $stmt->execute();

        if ($stmt->error) {
            error_log("Error executing query: " . $stmt->error);
            throw new Exception("Error executing query: " . $stmt->error);
        }

        $stmt->close();
        
        // Update the stock of the product in the products table
        $newStock = $availableStock - $orderQuantity;
        $updateQuery = "UPDATE products SET available_stocks = ? WHERE prod_ID = ?";
        $stmt = $conn->prepare($updateQuery);
        if ($stmt === false) {
            error_log("Prepare statement failed: " . $conn->error);
            throw new Exception("Prepare statement failed: " . $conn->error);
        }

        $stmt->bind_param("ii", $newStock, $prodId);
        $stmt->execute();

        if ($stmt->error) {
            error_log("Error updating product stock: " . $stmt->error);
            throw new Exception("Error updating product stock: " . $stmt->error);
        }

        $stmt->close();
    }

    // Commit transaction
    $conn->commit();
    error_log("Orders saved successfully.");
    echo json_encode(["message" => "Orders saved successfully"]);
} catch (Exception $e) {
    // Rollback transaction if an error occurs
    $conn->rollback();
    error_log("Error during transaction: " . $e->getMessage());
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}

// Close connection
$conn->close();
?>
