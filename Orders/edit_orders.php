<?php
include '../Login/editdatabase.php';
session_start();

$connection = mysqli_connect("localhost", "root", "", "stockup");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$order = [];
if (isset($_GET['order_ID'])) { 
    $id = $_GET['order_ID'];

    $query = "SELECT * FROM orders WHERE order_ID = '$id'";
    $result = mysqli_query($connection, $query); 

    if (!$result) {
        die("Query failed: " . mysqli_error($connection));
    } else {
        $order = mysqli_fetch_assoc($result); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link rel="stylesheet" href="../Products/prod.css">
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
        <div class="card">
            <h2>Edit Order</h2>

            <form action="../Login/editdatabase.php" method="POST">
                <input type="hidden" name="order_ID" value="<?php echo htmlspecialchars($order['order_ID']); ?>">
                
                <label for="customerName">Customer Name:</label>
                <input type="text" id="customerName" name="customerName" value="<?php echo isset($order['customerName']) ? htmlspecialchars($order['customerName']) : ''; ?>" required>

                <label for="customerEmail">Customer Email:</label>
                <input type="text" id="customerEmail" name="customerEmail" value="<?php echo isset($order['customerEmail']) ? htmlspecialchars($order['customerEmail']) : ''; ?>" required>

                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="order_quantity" value="<?php echo isset($order['order_quantity']) ? htmlspecialchars($order['order_quantity']) : ''; ?>" required>

                <button type="submit" class="button">Update Order</button>
                <button type="button" class="button" onclick="goToOrders()">Cancel</button>
            </form>
        </div>

        <footer>
            <p>&copy; 2024 StockUp Inventory Management System. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function goToOrders() {
            window.location.href = 'orders.html';
        }

        const navbar = document.getElementById('navbar');
        const hoverArea = document.getElementById('hover-area');
        const mainContent = document.getElementById('main-content');

        hoverArea.addEventListener('mouseenter', () => {
            navbar.style.marginLeft = '0';
            mainContent.style.marginLeft = '240px';
        });

        hoverArea.addEventListener('mouseleave', () => {
            if (!navbar.matches(':hover')) {
                navbar.style.marginLeft = '-220px';
                mainContent.style.marginLeft = '20px';
            }
        });

        navbar.addEventListener('mouseenter', () => {
            navbar.style.marginLeft = '0';
            mainContent.style.marginLeft = '240px';
        });

        navbar.addEventListener('mouseleave', () => {
            navbar.style.marginLeft = '-220px';
            mainContent.style.marginLeft = '20px';
        });

        function toggleDropdown(event, dropdownId) {
    event.preventDefault(); // Prevent default anchor click behavior
    const dropdown = document.getElementById(dropdownId);
    const isActive = dropdown.style.display === 'block';

    // Toggle the clicked dropdown
    dropdown.style.display = isActive ? 'none' : 'block';
}

// Close dropdown only if clicking outside and not on any dropdown
window.onclick = function (event) {
    if (!event.target.matches('.dropdown-toggle') && 
        !event.target.closest('.dropdown-content')) {
        const dropdowns = document.querySelectorAll('.dropdown-content');
        dropdowns.forEach(d => d.style.display = 'none');
    }
};
    </script>
</body>
</html>
