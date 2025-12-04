<?php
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

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['prodId'], $data['orderQuantity'])) {
    $prodId = (int)$data['prodId'];
    $orderQuantity = (int)$data['orderQuantity'];

    // Check current available stocks
    $stockCheckStmt = $conn->prepare("SELECT available_stocks FROM products WHERE prod_ID = ?");
    $stockCheckStmt->bind_param("i", $prodId);
    $stockCheckStmt->execute();
    $stockCheckStmt->bind_result($availableStocks);
    $stockCheckStmt->fetch();
    $stockCheckStmt->close();

    // Validate if there are enough available stocks
    if ($availableStocks >= $orderQuantity) {
        // Update available stocks in the database
        $stmt = $conn->prepare("UPDATE products SET prod_quantity = prod_quantity - ?, available_stocks = available_stocks - ? WHERE prod_ID = ?");
        
        if ($stmt) {
            $stmt->bind_param("iii", $orderQuantity, $orderQuantity, $prodId);
            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error executing query: ' . $stmt->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Statement preparation failed: ' . $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Insufficient stock available.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input data.']);
}

$conn->close();
?>
