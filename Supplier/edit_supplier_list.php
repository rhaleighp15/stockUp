<?php
include 'edit_supplier_list_database.php'; 
session_start();

$supplier = [];
if (isset($_GET['id'])) { 
    $id = $_GET['id'];

 
    $query = "SELECT * FROM suppliers WHERE supplier_id = '$id'";
    $result = mysqli_query($conn, $query); 

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    } else {
        $supplier = mysqli_fetch_assoc($result); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>
    <link rel="stylesheet" href="edit_supplier.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
<div class="hover-area" id="hover-area"></div>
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
            <h2>Edit Supplier</h2>
            <form action="edit_supplier_list_database.php" method="POST">
           
                <input type="hidden" name="supplier_id" value="<?php echo htmlspecialchars($supplier['supplier_id']); ?>">

                <label for="supplierName">Supplier Name:</label>
                <input type="text" id="supplierName" name="supplierName" value="<?php echo isset($supplier['supplier_name']) ? htmlspecialchars($supplier['supplier_name']) : ''; ?>" required>

                <label for="supplierAddress">Address:</label>
                <input type="text" id="supplierAddress" name="supplierAddress" value="<?php echo isset($supplier['supplier_address']) ? htmlspecialchars($supplier['supplier_address']) : ''; ?>" required>

                <label for="supplierContact">Contact No:</label>
                <input type="text" id="supplierContact" name="supplierContact" value="<?php echo isset($supplier['supplier_contact_no']) ? htmlspecialchars($supplier['supplier_contact_no']) : ''; ?>" required>

                <label for="supplierEmail">Email:</label>
                <input type="email" id="supplierEmail" name="supplierEmail" value="<?php echo isset($supplier['supplier_email']) ? htmlspecialchars($supplier['supplier_email']) : ''; ?>" required>

                <label for="confirmation">Confirmation Status:</label>
                <select id="confirmation" name="confirmation" required>
                    <option value="Confirmed" <?php echo (isset($supplier['confirmation']) && $supplier['confirmation'] === 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="Pending" <?php echo (isset($supplier['confirmation']) && $supplier['confirmation'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                </select>

                <button type="submit" class="button">Update Supplier</button>
                <button type="button" class="button" onclick="goToSuppliers()">Cancel</button>
            </form>
        </div>

        <footer>
            <p>&copy; 2024 StockUp Inventory Management System. All rights reserved.</p>
        </footer>
    </div>

    <script>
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
        function goToSuppliers() {
            window.location.href = 'supplier.php'; 
        }

        function goToProducts() {
                window.location.href = 'products.php'; 
            }
        
    </script>
</body>
</html>
