<?php
session_start();
include 'database.php';

if (isset($_SESSION['ID'])) {
    $userId = $_SESSION['ID'];  
    $query = "SELECT first_name, last_name FROM users WHERE ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'No user found']);
    }
} else {
    echo json_encode(['error' => 'User not logged in']);
}
?>
    