<?php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "stockup"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get bulk order details from the URL
$orderDetails = [];

// Collect bulk order details from the query parameters
foreach ($_GET as $key => $value) {
    if (strpos($key, 'userId') === 0) {
        $orderIndex = substr($key, 6); // Extract the index number (e.g., 1, 2, etc.)
        $orderDetails[] = [
            'userId' => $value,
            'customerName' => isset($_GET["customerName" . $orderIndex]) ? $_GET["customerName" . $orderIndex] : '',
            'orderQuantity' => isset($_GET["orderQuantity" . $orderIndex]) ? $_GET["orderQuantity" . $orderIndex] : '' // Ensure this is set
        ];
    }
}

// Fetch additional user details (like first name, last name, email) for each order
foreach ($orderDetails as &$order) {
    $userId = $order['userId'];
    $userQuery = "SELECT first_name, last_name, email FROM users WHERE ID = ?";
    $stmt = mysqli_prepare($conn, $userQuery);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $firstName, $lastName, $userEmail);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $order['firstName'] = $firstName;
    $order['lastName'] = $lastName;
    $order['userEmail'] = $userEmail;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders Form</title>
    <link rel="stylesheet" href="../Supplier/supplier.css"> <!-- Include your CSS file -->
</head>

<body>
<div class="navbar" id="navbar">
        <h2>Menu</h2>
        <a href="../Dashboard/Dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="../Items/items.html"><i class="fas fa-box"></i> Items</a>
        
        <div class="dropdown">
            <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event, 'productsDropdown')">
                <i class="fas fa-shopping-cart"></i> Purchase Orders
            </a>
            <div class="dropdown-content" id="productsDropdown">
                <a href="../Products/products.html">View Purchase Orders</a>
                <a href="../Products/add_prod.html">Add Purchase Orders</a>
                <a href="../Products/editproduct.html">Edit Purchase Orders</a>
            </div>
        </div>
        
        <div class="dropdown">
            <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event, 'ordersDropdown')">
                <i class="fas fa-cash-register"></i> Sales Orders
            </a>
            <div class="dropdown-content" id="ordersDropdown">
                <a href="../Orders/orders.html">View Sales Orders</a>
                <a href="../Orders/add_order.html">Add Sales Orders</a>
                <a href="../Orders/editOrder.html">Edit Sales Orders</a>
            </div>
        </div>
        
        <div class="dropdown">
            <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event, 'supplierDropdown')">
                <i class="fas fa-industry"></i> Suppliers
            </a>
            <div class="dropdown-content" id="supplierDropdown">
                <a href="../Supplier/supplier.php">Supplier List</a>
                <a href="../Supplier/tracking.html">Tracking Purchase Orders</a>
                <a href="../Supplier/register_supplier.php">Register Supplier</a>
            </div>
        </div>
        
        <a href="../Logout/logout.html"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="hover-area" id="hover-area"></div>

    <div class="main-content" id="main-content">
        <div class="container">
            <h2>Customer Orders Form</h2>
            <form action="submit_customer_order.php" method="POST">

                <h3>Customer Order Details</h3>
                <table class="order-details">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Order Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($orderDetails)) : ?>
                        <?php foreach ($orderDetails as $order) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['userId']); ?></td>
                                <td><?php echo htmlspecialchars($order['customerName']); ?></td>
                                <td><?php echo htmlspecialchars($order['userEmail']); ?></td>
                                <td><?php echo htmlspecialchars($order['orderQuantity']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="4">No order details found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <h4>Additional Information</h4>
                <label for="notes">Notes:</label>
                <textarea id="notes" name="notes" rows="4" cols="50" placeholder="Enter any additional notes here..."></textarea>

                <div class="button-container">
                    <button type="submit">Submit Customer Order</button>
                    <button type="button" onclick="window.history.back()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // JavaScript to handle any additional modal functionality, if needed
    </script>
</body>
</html>
