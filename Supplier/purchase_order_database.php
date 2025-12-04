<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve purchase order details from POST
$detail_id = $_POST['detail_id'];
$supplier_id = $_POST['supplier_id'];
$total_quantity = $_POST['total_quantity'];
$total_cost = $_POST['total_cost'];
$status = 'pending'; // Default status

// Start the transaction
mysqli_begin_transaction($conn);

try {
    // Insert the main purchase order into purchase_orders table
    $poQuery = "INSERT INTO purchase_orders (detail_id, supplier_id, quantity_ordered, total_cost, status) 
                VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $poQuery);
    mysqli_stmt_bind_param($stmt, 'iiids', $detail_id, $supplier_id, $total_quantity, $total_cost, $status);

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error executing purchase order insertion: " . mysqli_error($conn));
    }

    // Retrieve the last inserted po_id
    $po_id = mysqli_insert_id($conn);

    // Prepare to insert each product detail into the invoice
    $product_ids = $_POST['product_ids']; // Array of product IDs
    $quantities = $_POST['quantities'];   // Array of quantities
    $prices = $_POST['prices'];           // Array of unit prices

    // Ensure the PO ID exists in the purchase_orders table
    $checkPoQuery = "SELECT po_id FROM purchase_orders WHERE po_id = ?";
    $checkStmt = mysqli_prepare($conn, $checkPoQuery);
    mysqli_stmt_bind_param($checkStmt, 'i', $po_id);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_store_result($checkStmt);

    if (mysqli_stmt_num_rows($checkStmt) == 0) {
        throw new Exception("Invalid PO ID. The purchase order does not exist.");
    }

    // Insert product details into the invoice table
    $detailQuery = "INSERT INTO invoice (po_id, product_id, quantity, total_price) 
                    VALUES (?, ?, ?, ?)";
    $detailStmt = mysqli_prepare($conn, $detailQuery);

    foreach ($product_ids as $index => $product_id) {
        $quantity = $quantities[$index];
        $total_price = $quantity * $prices[$index];

        // Bind parameters and execute the insert statement
        mysqli_stmt_bind_param($detailStmt, 'iiid', $po_id, $product_id, $quantity, $total_price);
        if (!mysqli_stmt_execute($detailStmt)) {
            throw new Exception("Error inserting into invoice: " . mysqli_error($conn));
        }
    }

    // Commit the transaction if everything is successful
    mysqli_commit($conn);

    // Success message
    echo "Purchase order saved successfully!";

} catch (Exception $e) {
    // Rollback transaction if an error occurs
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
} finally {
    // Clean up and close statements
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($detailStmt);
    mysqli_stmt_close($checkStmt);
    mysqli_close($conn);
}
?>
