<?php
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

try {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }

    // Get po_id from URL for fetching invoice details
    $poId = $_GET['poId'] ?? '';
    if (!$poId) {
        throw new Exception("Invoice ID is missing.");
    }

    // Fetch aggregated product details from the invoice table based on po_id
    $invoiceQuery = "SELECT product_id, SUM(quantity) AS total_quantity, SUM(total_price) AS total_cost
                     FROM invoice
                     WHERE po_id = ?
                     GROUP BY product_id";  // Aggregate by product_id
    $stmt = mysqli_prepare($conn, $invoiceQuery);
    mysqli_stmt_bind_param($stmt, 'i', $poId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $productId, $totalQuantity, $totalCost);

    $products = [];
    while (mysqli_stmt_fetch($stmt)) {
        $products[] = [
            'productId' => $productId,
            'totalQuantity' => $totalQuantity,
            'totalCost' => $totalCost
        ];
    }

    mysqli_stmt_close($stmt);

    // Fetch product details for the products in the invoice
    $productIds = array_column($products, 'productId');
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $productQuery = "SELECT prod_ID, prod_name, cost_price FROM products WHERE prod_ID IN ($placeholders)";
    $stmt = mysqli_prepare($conn, $productQuery);
    mysqli_stmt_bind_param($stmt, str_repeat('i', count($productIds)), ...$productIds);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $prodId, $prodName, $costPrice);

    $productDetails = [];
    while (mysqli_stmt_fetch($stmt)) {
        $productDetails[$prodId] = [
            'prodName' => $prodName,
            'costPrice' => $costPrice
        ];
    }

    mysqli_stmt_close($stmt);

    // Fetch supplier details for the given po_id
    $supplierQuery = "SELECT supplier_name, supplier_address, supplier_contact_no, supplier_email 
                      FROM suppliers 
                      WHERE supplier_id = (SELECT supplier_id FROM purchase_orders WHERE po_id = ?)";
    $stmt = mysqli_prepare($conn, $supplierQuery);
    mysqli_stmt_bind_param($stmt, 'i', $poId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $supplierName, $supplierAddress, $supplierContactNo, $supplierEmail);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    echo "<script>alert('An error occurred: {$e->getMessage()}'); window.history.back();</script>";
    exit;
} finally {
    if ($conn) {
        mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Details</title>
    <link rel="stylesheet" href="billformat.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

    
</head>
<body>

<div class="main-content">
<div class="company-name">
        <h1>StockUp</h1>
    </div>    

<h2>Invoice Details</h2>

    <!-- Supplier Details Section -->
    <div class="invoice-header">
        <div class="company-info">
            <p><strong>Supplier:</strong> <?php echo htmlspecialchars($supplierName); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($supplierAddress); ?></p>
            <p><strong>Contact No:</strong> <?php echo htmlspecialchars($supplierContactNo); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($supplierEmail); ?></p>
        </div>
        <div class="po-info">
            <p><strong>Date:</strong> <?php echo date('F j, Y'); ?></p> <!-- Use current date -->
        </div>
    </div>

    <!-- Product Table -->
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Cost Price</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($productDetails[$product['productId']]['prodName']); ?></td>
                    <td><?php echo htmlspecialchars($product['totalQuantity']); ?></td>
                    <td><?php echo number_format($productDetails[$product['productId']]['costPrice'], 2); ?></td>
                    <td><?php echo number_format($product['totalCost'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Grand Total Section -->
    <div class="grand-total">
        <p><strong>Grand Total:</strong> <?php echo number_format(array_sum(array_column($products, 'totalCost')), 2); ?></p>
    </div>

    <!-- Action Buttons -->
    
</div>
<div class="buttons">
        <button onclick="printInvoice()">Print Invoice</button>
        <button onclick="goToTracking()">Go to Tracking</button>
    </div>

    <script>
        function goToTracking() {
    const userConfirmed = confirm(
        "Please ensure you have printed your invoice before proceeding to the tracking page." +
        " You will not be able to return to it.\n\n" +
        "We will not be liable for any loss of access to the invoice after proceeding."
    );
    if (userConfirmed) {
        window.location.href = 'tracking.html';
    }
}

    function printInvoice() {
            window.print();
        }

        

    </script>
</body>
</html>
