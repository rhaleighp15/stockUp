<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['deleteSuppliers'])) {
    $supplierIds = json_decode($_POST['deleteSuppliers'], true);

    if (!empty($supplierIds)) {
        $ids = implode(',', array_map('intval', $supplierIds));
        $query = "DELETE FROM suppliers WHERE supplier_id IN ($ids)";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No suppliers selected']);
    }

    mysqli_close($conn);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
