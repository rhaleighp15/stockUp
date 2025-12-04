<?php
include 'db.php'; // Include the database connection file

// Fetch total orders
$totalOrdersQuery = "SELECT COUNT(order_ID) AS total_orders FROM orders";
$totalOrdersResult = $conn->query($totalOrdersQuery) or die("Error in Total Orders Query: " . $conn->error);
$totalOrders = $totalOrdersResult->fetch_assoc()['total_orders'] ?? 0;

// Fetch total products
$totalProductsQuery = "SELECT COUNT(prod_Id) AS total_products FROM products";
$totalProductsResult = $conn->query($totalProductsQuery) or die("Error in Total Products Query: " . $conn->error);
$totalProducts = $totalProductsResult->fetch_assoc()['total_products'] ?? 0;

// Fetch low stock alerts
$lowStockQuery = "SELECT COUNT(prod_Id) AS low_stock FROM products WHERE available_stocks < 10";
$lowStockResult = $conn->query($lowStockQuery) or die("Error in Low Stock Query: " . $conn->error);
$lowStockAlerts = $lowStockResult->fetch_assoc()['low_stock'] ?? 0;

// Fetch revenue
$revenueQuery = "SELECT SUM(total_amount) AS total_revenue FROM orders";
$revenueResult = $conn->query($revenueQuery) or die("Error in Revenue Query: " . $conn->error);
$revenue = $revenueResult->fetch_assoc()['total_revenue'] ?? 0;

// Fetch pending purchase orders
$pendingOrdersQuery = "SELECT COUNT(po_id) AS pending_orders FROM purchase_orders WHERE status = 'pending'";
$pendingOrdersResult = $conn->query($pendingOrdersQuery) or die("Error in Pending Orders Query: " . $conn->error);
$pendingOrders = $pendingOrdersResult->fetch_assoc()['pending_orders'] ?? 0;

// Fetch top product in sales
$topProductQuery = "
    SELECT o.prod_name, SUM(o.order_quantity) AS total_sold 
    FROM orders o 
    GROUP BY o.prod_name 
    ORDER BY total_sold DESC 
    LIMIT 1";
$topProductResult = $conn->query($topProductQuery) or die("Error in Top Product Query: " . $conn->error);
$topProduct = $topProductResult->fetch_assoc()['prod_name'] ?? "N/A";

// Fetch recent transactions
$recentTransactionsQuery = "
    SELECT o.created_at, o.customerName, o.prod_name, o.total_amount 
    FROM orders o
    ORDER BY o.created_at DESC
    LIMIT 5";
$recentTransactions = $conn->query($recentTransactionsQuery) or die("Error in Recent Transactions Query: " . $conn->error);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Dashboard</title>
    <link rel="stylesheet" href="try.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        
        h1 {
            text-align: center;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            padding: 20px;
        }
        
    </style>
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
        <h1>Sales Activity</h1>
        <div class="grid">
            <div class="card">
                <h3>Total Orders</h3>
                <p id="total-orders"><?= $totalOrders ?></p>
            </div>
            <div class="card">
                <h3>Total Products</h3>
                <p id="products-in-stock"><?= $totalProducts ?></p>
            </div>
            <div class="card">
                <h3>Low Stock Alerts</h3>
                <p id="low-stock-alerts"><?= $lowStockAlerts ?></p>
            </div>
            <div class="card">
                <h3>Revenue</h3>
                <p id="revenue">$<?= number_format($revenue, 2) ?></p>
            </div>
            <div class="card">
                <h3>Pending Purchase Orders</h3>
                <p id="pending-orders"><?= $pendingOrders ?></p>
            </div>
            <div class="card">
                <h3>Top Product in Sales</h3>
                <p id="top-product"><?= $topProduct ?></p>
            </div>
        </div>

        <div class="chart-container">
            <h3>Sales Overview</h3>
            <canvas id="salesChart"></canvas>
        </div>

        <div class="table-container">
            <h3>Recent Transactions</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Product Name</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody id="recent-transactions">
                    <?php
                    if ($recentTransactions->num_rows > 0) {
                        while ($row = $recentTransactions->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['created_at']}</td>
                                    <td>{$row['customerName']}</td>
                                    <td>{$row['prod_name']}</td>
                                    <td>$" . number_format($row['total_amount'], 2) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No recent transactions available.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('salesChart').getContext('2d');

    // Fetch data from the API
    fetch('get_sales_data.php')
        .then(response => response.json())
        .then(data => {
            const salesChart = new Chart(ctx, {
                type: 'bar', // Bar chart for better clarity
                data: {
                    labels: data.labels, // Dynamic weekly labels from PHP
                    datasets: [{
                        label: 'Weekly Sales',
                        data: data.data, // Dynamic weekly data from PHP
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Weeks'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Sales Amount'
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error fetching weekly sales data:', error);
        });
});



        const navbar = document.getElementById('navbar');
        const hoverArea = document.getElementById('hover-area');
        const mainContent = document.getElementById('main-content');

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

    </script>
</body>
</html>
