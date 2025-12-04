<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Enable error logging
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

error_log("save_orders.php script started");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup"; 

// Database connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (mysqli_connect_error()) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die(json_encode(['message' => 'Database connection failed: ' . mysqli_connect_error()])); 
}

error_log("Database connection successful");

session_start(); 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    error_log("User not logged in");
    echo json_encode(['message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id'];
error_log("User ID: " . $userId);

// Get the input data
$input = file_get_contents("php://input");
error_log("Received input: " . $input);

$data = json_decode($input, true);
error_log("Decoded data: " . print_r($data, true));

if (!empty($data)) {
    foreach ($data as $row) {
        // Validate the input data
        $requiredFields = ['customerName', 'customerEmail', 'userId', 'prod_ID', 'prod_name', 'order_quantity', 'selling_price'];
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (!isset($row[$field])) {
                $missingFields[] = $field;
            }
        }
        if (!empty($missingFields)) {
            error_log("Missing fields: " . implode(', ', $missingFields));
            echo json_encode(['message' => 'Invalid input data. Missing fields: ' . implode(', ', $missingFields)]);
            exit();
        }

        // Fetch prod_quantity from the database to set as order_stocks
        $prod_ID = $row['prod_ID'];
        $quantityQuery = $conn->prepare("SELECT prod_quantity FROM products WHERE prod_ID = ?");
        $quantityQuery->bind_param("i", $prod_ID);
        $quantityQuery->execute();
        $quantityQuery->bind_result($prod_quantity);
        $quantityQuery->fetch();
        $quantityQuery->close();

        if ($prod_quantity === null) {
            error_log("Product ID not found: " . $prod_ID);
            echo json_encode(['message' => 'Invalid Product ID: ' . $prod_ID]);
            exit();
        }

        // Calculate the total amount
        $order_quantity = $row['order_quantity'];
        $selling_price = $row['selling_price'];
        $total_amount = $order_quantity * $selling_price;

        // Prepare the SQL statement to insert the order
        $stmt = $conn->prepare("INSERT INTO orders (customerName, customerEmail, userId, prod_ID, prod_name, order_quantity, selling_price, order_stocks, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssiisddds", $customerName, $customerEmail, $userId, $prod_ID, $prod_name, $order_quantity, $selling_price, $order_stocks, $total_amount);

        // Set the parameters and execute the query
        $customerName = $row['customerName'];
        $customerEmail = $row['customerEmail'];
        $prod_name = $row['prod_name'];
        $order_stocks = $prod_quantity; // Set order_stocks to prod_quantity

        if ($stmt->execute()) {
            error_log("Order inserted successfully");
            echo json_encode(['message' => 'Orders saved successfully']);
        } else {
            error_log("Error inserting order: " . $stmt->error);
            echo json_encode(['message' => 'Failed to save order: ' . $stmt->error]);
        }
    }
} else {
    error_log("No input data received");
    echo json_encode(['message' => 'No input data received']);
}

// Close the database connection
$conn->close();
?>

