<?php
// Start session and include the database connection
include 'editproduct_database.php';
session_start();

// Create a connection to the database
$connection = mysqli_connect("localhost", "root", "", "stockup");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

$product = [];
if (isset($_GET['prod_ID'])) { 
    // Sanitize and fetch the product ID from the query parameter
    $prodID = intval($_GET['prod_ID']); 

    // Prepared statement to safely retrieve product details
    $query = "SELECT * FROM products WHERE prod_ID = ?";
    if ($stmt = mysqli_prepare($connection, $query)) {
        // Bind the parameter to the prepared statement
        mysqli_stmt_bind_param($stmt, "i", $prodID);
        
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if ($result) {
                $product = mysqli_fetch_assoc($result); 
            } else {
                // Handle case where no results are found
                echo '<script>alert("Product not found."); window.location.href = "products.html";</script>';
                exit;
            }
        } else {
            die("Error executing query: " . mysqli_error($connection));
        }
        
        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        die("Error preparing statement: " . mysqli_error($connection));
    }
}

mysqli_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="prod.css">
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

    <div class="main-content" id="main-content">
        <div class="card">
            <h2>Edit Product</h2>

            <form action="editproduct_database.php" method="POST">
                <input type="hidden" name="prod_ID" value="<?php echo htmlspecialchars($product['prod_ID']); ?>">

                <label for="productName">Product Name:</label>
                <input type="text" id="productName" name="prod_name" value="<?php echo isset($product['prod_name']) ? htmlspecialchars($product['prod_name']) : ''; ?>" required>

                <label for="availableStock">Available Stock:</label>
                <input type="number" id="availableStock" name="available_stocks" value="<?php echo isset($product['available_stocks']) ? htmlspecialchars($product['available_stocks']) : ''; ?>" required>

                <label for="sellingPrice">Selling Price:</label>
                <input type="number" id="sellingPrice" name="selling_price" value="<?php echo isset($product['selling_price']) ? htmlspecialchars($product['selling_price']) : ''; ?>" required>

                <label for="unitCost">Unit Cost:</label>
                <input type="number" step="0.01" id="unitCost" name="cost_price" value="<?php echo isset($product['cost_price']) ? htmlspecialchars($product['cost_price']) : ''; ?>" required>

                <button type="submit" class="button">Update Product</button>
                <button type="button" class="button" onclick="goToProducts()">Cancel</button>
            </form>
        </div>

        <footer>
            <p>&copy; 2024 StockUp Inventory Management System. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function goToProducts() {
            window.location.href = 'products.html';  // Adjusted to your HTML product page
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
