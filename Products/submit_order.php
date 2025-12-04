<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (mysqli_connect_error()) {
    die(json_encode(['message' => 'Database connection failed: ' . mysqli_connect_error()]));
}
error_log("Database connected successfully.");

session_start(); 

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['message' => 'User not logged in']);
    exit();
}

$userId = $_SESSION['user_id']; 

$data = json_decode(file_get_contents("php://input"), true);
error_log("Received data: " . json_encode($data)); // Log received data

if (!empty($data)) {
    foreach ($data as $row) {
        if (!isset($row['prod_name'], $row['selling_price'], $row['unit_cost'], $row['prod_quantity'])) {
            echo json_encode(['message' => 'Invalid input data.']);
            exit();
        }

        $prod_name = $conn->real_escape_string($row['prod_name']);
        $selling_price = (float) $row['selling_price']; 
        $unit_cost = (float) $row['unit_cost'];
        $prod_quantity = (int) $row['prod_quantity'];
        $available_stocks = $prod_quantity;

        $stmt = $conn->prepare("INSERT INTO orders (userId, prod_name, selling_price, cost_price, prod_quantity, available_stocks) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("isdiii", $userId, $prod_name, $selling_price, $unit_cost, $prod_quantity, $available_stocks);
            
            if (!$stmt->execute()) {
                error_log('Execute failed: ' . $stmt->error);
                echo json_encode(['message' => 'Error executing query: ' . $stmt->error]);
                exit();
            }
        } else {
            error_log('Statement preparation failed: ' . $conn->error);
            echo json_encode(['message' => 'Statement preparation failed: ' . $conn->error]);
            exit();
        }
    }
    echo json_encode(['message' => 'Products saved successfully']);
} else {
    echo json_encode(['message' => 'No data received.']);
}

if (isset($stmt)) {
    $stmt->close();
}

$conn->close();
?>
