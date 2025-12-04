<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

try {
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }

    $supplierId = $_GET['supplierId'] ?? '';
    $invoice = [];

    // Process product details from URL parameters
    foreach ($_GET as $key => $value) {
        if (strpos($key, 'productId') === 0) {
            $productId = $value;
            $quantityKey = "quantity" . substr($key, 9); // Match quantity parameter for the product
            $quantity = $_GET[$quantityKey] ?? 0;

            $productQuery = "SELECT prod_name, cost_price, available_stocks FROM products WHERE prod_ID = ?";
            $stmt = mysqli_prepare($conn, $productQuery);
            mysqli_stmt_bind_param($stmt, 'i', $productId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $prodName, $costPrice, $availableStocks);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            $invoice[$productId] = [
                'productId' => $productId,
                'productName' => $prodName,
                'costPrice' => $costPrice,
                'quantity' => $quantity,
                'totalCost' => $costPrice * $quantity,
            ];
        }
    }

    // Fetch supplier details
    $supplierQuery = "SELECT supplier_name, supplier_address, supplier_contact_no, supplier_email FROM suppliers WHERE supplier_id = ?";
    $stmt = mysqli_prepare($conn, $supplierQuery);
    mysqli_stmt_bind_param($stmt, 'i', $supplierId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $supplierName, $supplierAddress, $supplierContactNo, $supplierEmail);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // If form submitted, process and save the order
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = 'pending';

        mysqli_begin_transaction($conn);

        try {
            // Prepare the query for inserting purchase orders
            $poQuery = "INSERT INTO purchase_orders (prod_ID, prod_name, cost_price, quantity_ordered, total_cost, supplier_id, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $poQuery);

            // To prevent duplicates, we will track which product IDs have been inserted
            $productIdsInOrder = [];

            foreach ($invoice as $order) {
                $productId = $order['productId'];
                if (in_array($productId, $productIdsInOrder)) {
                    continue; // Skip if product already inserted
                }

                $prodName = $order['productName'];
                $costPrice = $order['costPrice'];
                $quantity = $order['quantity'];
                $totalPrice = $order['totalCost'];

                mysqli_stmt_bind_param($stmt, 'issidis', $productId, $prodName, $costPrice, $quantity, $totalPrice, $supplierId, $status);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Error inserting into purchase_orders: " . mysqli_error($conn));
                }

                // Mark this product as inserted
                $productIdsInOrder[] = $productId;
            }

            // Fetch the po_id of the most recent purchase order for the given supplier
            $poIdQuery = "SELECT po_id FROM purchase_orders WHERE supplier_id = ? AND status = 'pending' ORDER BY po_id DESC LIMIT 1";
            $stmt = mysqli_prepare($conn, $poIdQuery);
            mysqli_stmt_bind_param($stmt, 'i', $supplierId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $poId);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$poId) {
                throw new Exception("No pending purchase order found for this supplier.");
            }

            // Insert invoice details into the invoice table for each product
            $invoiceQuery = "INSERT INTO invoice (po_id, product_id, quantity, total_price) 
                             VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $invoiceQuery);

            foreach ($invoice as $productId => $order) {
                $quantity = $order['quantity'];
                $totalPrice = $order['totalCost'];

                mysqli_stmt_bind_param($stmt, 'iiid', $poId, $productId, $quantity, $totalPrice);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Error inserting into invoice: " . mysqli_error($conn));
                }
            }
            mysqli_stmt_close($stmt);

            // Commit the transaction
            mysqli_commit($conn);

            // Redirect to the invoice page, passing the po_id as a query parameter
            echo "<script>
                    alert('Purchase order submitted successfully!');
                    window.location.href='billformat.php?poId=" . $poId . "';
                  </script>";
            exit;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>
                    alert('An error occurred: {$e->getMessage()}');
                    window.history.back();
                  </script>";
            exit;
        }
    }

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
    <title>Purchase Order Form</title>
    <link rel="stylesheet" href="purchase_order.css">
</head>
<body>

<div class="main-content">
<div class="company-name">
        <h1>StockUp</h1>
    </div>    
    <div class="container">
        <h2>Purchase Order Form</h2>
        
        <form method="POST">
            <input type="hidden" name="supplierId" value="<?php echo htmlspecialchars($supplierId); ?>">
            
            <h3>Supplier Details</h3>
            <table class="supplier-details">
                <thead>
                    <tr>
                        <th>Supplier ID</th>
                        <th>Supplier Name</th>
                        <th>Supplier Address</th>
                        <th>Supplier Contact No</th>
                        <th>Supplier Email</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($supplierId); ?></td>
                        <td><?php echo htmlspecialchars($supplierName); ?></td>
                        <td><?php echo htmlspecialchars($supplierAddress); ?></td>
                        <td><?php echo htmlspecialchars($supplierContactNo); ?></td>
                        <td><?php echo htmlspecialchars($supplierEmail); ?></td>
                    </tr>
                </tbody>
            </table>

            <h3>Order Details</h3>
            <table class="order-details">
                <thead>
                    <tr>
                        <th>Product Id</th>
                        <th>Product Name</th>
                        <th>Cost Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoice as $order) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['productId']); ?></td>
                            <td><?php echo htmlspecialchars($order['productName']); ?></td>
                            <td><?php echo number_format($order['costPrice'], 2); ?></td>
                            <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                            <td><?php echo number_format($order['totalCost'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="button-container">
                <button type="submit" class="submit-button">Submit Purchase Order</button>
                <button type="button" class="cancel-button" onclick="window.location.href = '../Supplier/supplier.php';">Cancel</button>
            </div>

            <h3>Grand Total: 
                <span>
                    <?php 
                    echo number_format(array_sum(array_column($invoice, 'totalCost')), 2);
                    ?>
                </span>
            </h3>
        </form>
    </div>
</div>
</body>
</html>
