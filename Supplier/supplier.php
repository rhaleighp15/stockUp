<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "stockup"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch suppliers
$supplierQuery = "SELECT supplier_id, supplier_name, supplier_address, supplier_contact_no, supplier_email, confirmation FROM suppliers";
$supplierResult = mysqli_query($conn, $supplierQuery);

if (!$supplierResult) {
    echo "Supplier query failed: " . mysqli_error($conn);
    mysqli_close($conn);
    exit();
}

// Fetch products
$productQuery = "SELECT prod_ID, prod_name, prod_price, prod_quantity, cost_price, selling_price, available_stocks FROM products";
$productResult = mysqli_query($conn, $productQuery);

if (!$productResult) {
    echo "Product query failed: " . mysqli_error($conn);
    mysqli_close($conn);
    exit();
}

// Define the low-stock threshold
$lowStockThreshold = 10;

// Query low-stock products
$lowStockQuery = "SELECT prod_name, available_stocks FROM products WHERE available_stocks < $lowStockThreshold";
$lowStockResult = mysqli_query($conn, $lowStockQuery);

$lowStockProducts = [];
if ($lowStockResult && mysqli_num_rows($lowStockResult) > 0) {
    while ($product = mysqli_fetch_assoc($lowStockResult)) {
        $lowStockProducts[] = $product;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier List</title>
    <link rel="stylesheet" href="supplier.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
        <h2>Supplier List</h2>

        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Supplier ID</th>
                    <th>Supplier Name</th>
                    <th>Address</th>
                    <th>Contact No</th>
                    <th>Email</th>
                    <th>Confirmation Status</th>
                    <th>Purchase Order</th>
                    <th>Edit</th> 
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($supplierResult) > 0) {
                    while ($row = mysqli_fetch_assoc($supplierResult)) {
                        // Check if the supplier is pending
                        $isPending = strtolower($row['confirmation']) === 'pending'; // Adjust case-insensitivity
            
                        echo "<tr>
                                <td><input type='checkbox' class='delete-checkbox' value='" . $row['supplier_id'] . "'></td>
                                <td>" . $row['supplier_id'] . "</td>
                                <td>" . $row['supplier_name'] . "</td>
                                <td>" . $row['supplier_address'] . "</td>
                                <td>" . $row['supplier_contact_no'] . "</td>
                                <td>" . $row['supplier_email'] . "</td>
                                <td>" . $row['confirmation'] . "</td>
                                <td>
                                    <button 
                                        onclick=\"showModal('" . $row['supplier_id'] . "','" . $row['supplier_name'] . "')\" 
                                        class='select-button' 
                                        " . ($isPending ? "disabled style='cursor: not-allowed; background-color: #ccc;'" : "") . "
                                    >
                                        Select
                                    </button>
                                </td>
                                <td>
                                    <form action='edit_supplier_list.php' method='GET'>
                                        <input type='hidden' name='id' value='" . $row['supplier_id'] . "'>
                                        <input type='submit' class='edit-button' value='Edit'>
                                    </form>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No suppliers found.</td></tr>"; 
                }
                
                ?>
            </tbody>
        </table>

        <div class="button-container">
            <button onclick="window.location.href='register_supplier.php'">Register Supplier</button>
            <button onclick="deleteSelectedSuppliers()">Delete Selected Suppliers</button>
        </div>

        <!-- Hidden form for deleting suppliers -->
        <form id="deleteForm" action="delete_supplier.php" method="POST" style="display: none;">
            <input type="hidden" name="supplier_ids" id="supplier_ids">
        </form>


        <!-- Modal -->
        <div id="quantityModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Choose Products</h3>
        <p id="modalProductInfo"></p>

        <!-- Product List -->
        <table>
            <thead>
                <tr>
                    <th>Select</th>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Selling Price</th> <!-- Selling Price is kept -->
                    <th>Available Stocks</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Threshold for low stock
                $lowStockThreshold = 5; 

                if (mysqli_num_rows($productResult) > 0) {
                    while ($product = mysqli_fetch_assoc($productResult)) {
                        // Check if the stock is low
                        $rowClass = $product['available_stocks'] <= $lowStockThreshold ? "low-stock" : "";

                        echo "<tr class='$rowClass'>
                                <td>
                                    <input type='checkbox' name='productCheckbox' value='" . $product['prod_ID'] . "'>
                                </td>
                                <td>" . $product['prod_ID'] . "</td>
                                <td>" . $product['prod_name'] . "</td>
                                <td>" . $product['selling_price'] . "</td>
                                <td>" . $product['available_stocks'] . "</td>
                                <td>
                                    <input type='number' name='quantityInput' min='1' value='0'>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No products found.</td></tr>"; // Adjusted colspan to match the table
                }
                ?>
            </tbody>
        </table>
                
                <button class="button" id="confirmOrderButton" onclick="confirmOrder()">Proceed To Purchase Order</button>
            </div>
        </div>

        <script>
    function confirmOrder() {
    const checkboxes = document.querySelectorAll("input[name='productCheckbox']:checked");
    if (checkboxes.length === 0) {
        alert("Please select at least one product before proceeding.");
        return;
    }

        // Collect selected product IDs and ensure they are unique by using the index
        const selectedProducts = Array.from(checkboxes).map((checkbox) => {
        const row = checkbox.closest('tr'); // Get the table row of the checkbox
        const productId = checkbox.value; // Get the product ID
        const quantity = row.querySelector("input[name='quantityInput']").value; // Get the quantity input value
        return { productId, quantity };
    });

        // Debug output to verify selected products
        console.log("Selected products:", selectedProducts);


        // Close the modal after selection
        closeModal();

        // Get the supplier ID from the global window object
        const supplierId = window.selectedSupplierId;

        // Build query parameters for the selected products
        const queryParams = selectedProducts.map((product, index) => 
        `productId${index + 1}=${product.productId}&quantity${index + 1}=${product.quantity}`
    ).join('&');

        console.log("Generated query params:", queryParams); // Debugging output

        // Redirect to the purchase order page with the supplierId and product details
        window.location.href = `purchase_order.php?supplierId=${supplierId}&${queryParams}`;
    }

    function showModal(supplierId, supplierName) {
        document.getElementById("modalProductInfo").innerText = `Supplier: ${supplierName}`;
        window.selectedSupplierId = supplierId;  // Store supplierId globally for the order
        document.getElementById("quantityModal").style.display = "block"; // Show modal
    }

    function closeModal() {
        document.getElementById("quantityModal").style.display = "none"; // Close modal
    }

    function deleteSelectedSuppliers() {
                const checkboxes = document.querySelectorAll(".delete-checkbox:checked");
                const supplierIds = Array.from(checkboxes).map(cb => cb.value);

                if (supplierIds.length === 0) {
                    alert("Please select at least one supplier to delete.");
                    return;
                }

                if (confirm("Are you sure you want to delete the selected suppliers?")) {
                    document.getElementById("supplier_ids").value = supplierIds.join(",");
                    document.getElementById("deleteForm").submit();
                }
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

        // Close dropdown if clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.dropdown-toggle')) {
                const dropdowns = document.querySelectorAll('.dropdown-content');
                dropdowns.forEach(d => d.style.display = 'none');
            }
        }

        function closeModal() {
    // Close the modal
    document.getElementById("quantityModal").style.display = "none";

    // Reset all checkboxes in the modal
    const checkboxes = document.querySelectorAll("input[name='productCheckbox']");
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });

    // Reset all quantity inputs in the modal
    const quantityInputs = document.querySelectorAll("input[name='quantityInput']");
    quantityInputs.forEach(input => {
        input.value = 1; // Set to default value of 1
    });
}

 // Pass PHP low-stock products to JavaScript
 const lowStockProducts = <?php echo json_encode($lowStockProducts); ?>;

function showModal(supplierId, supplierName) {
    // Show the modal with supplier info
    document.getElementById("modalProductInfo").innerText = `Supplier: ${supplierName}`;
    window.selectedSupplierId = supplierId; // Store the supplier ID globally
    document.getElementById("quantityModal").style.display = "block"; // Display the modal

    // Check and alert for low-stock products
    if (lowStockProducts.length > 0) {
        let message = "The following products are low in stock:\n\n";
        lowStockProducts.forEach(product => {
            message += `${product.prod_name}: ${product.available_stocks} remaining\n`;
        });
        alert(message + "\nPlease consider ordering these products.");
    }
}

</script>

    </div>
</div>
</body>
</html>

<?php
mysqli_close($conn);
?>