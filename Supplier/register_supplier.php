<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Supplier Management</title>
    <link rel="stylesheet" href="registersupplier.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<body>
<div class="navbar" id="navbar">
    <h2>Menu</h2>
    <div class="hover-area" id="hover-area"></div>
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
        

<div class="container">
    <h2>Register Supplier</h2>

    <form action="supplier_database.php" method="POST"> 
    <label for="supplier_name">Supplier Name:</label>
    <input type="text" id="supplier_name" name="supplier_name" required>

    <label for="supplier_address">Supplier Address:</label>
    <input type="text" id="supplier_address" name="supplier_address" required>

    <label for="supplier_contact_no">Supplier Contact Number:</label>
    <input type="text" id="supplier_contact_no" name="supplier_contact_no" required>

    <label for="supplier_email">Supplier Email:</label>
    <input type="email" id="supplier_email" name="supplier_email" required>


    <input type="submit" value="Register Supplier">
    <button class="back-button" onclick="history.back()">Go Back</button>
</form>




    <footer>
            <p>&copy; 2024 StockUp Inventory Management System. All rights reserved.</p>
        </footer>
    </div>
</div>

<script>
    function goToProducts() {
        window.location.href = 'products.php'; 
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
