<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");


$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "stockup"; 


$connection = new mysqli($servername, $username, $password, $dbname);


if ($connection->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $connection->connect_error]));
}


$input = json_decode(file_get_contents('php://input'), true);


$ids = $input['ids'] ?? null; 


if (!empty($ids) && is_array($ids)) {
 
    $ids = array_map('intval', $ids); 
    $idsString = implode(',', $ids); 

    
    $query = "DELETE FROM purchase_orders WHERE po_id IN ($idsString)"; 

  
    error_log("Executing query: $query");

 
    if ($connection->query($query) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Selected products deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting products: ' . $connection->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid or missing IDs.']);
}


$connection->close();
?>
