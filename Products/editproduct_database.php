<?php

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "stockup");

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input values
    $prodid = intval($_POST['prod_ID']); 
    $prodName = mysqli_real_escape_string($connection, $_POST['prod_name']);
    $productPrice = intval($_POST['selling_price']);
    $costPrice = intval($_POST['cost_price']);
    $availableStock = intval($_POST['available_stocks']);  // Changed prod_quantity to available_stocks

    // Prepare the SQL update query
    $updateQuery = "UPDATE products 
                    SET prod_name='$prodName', selling_price='$productPrice', cost_price='$costPrice', available_stocks='$availableStock' 
                    WHERE prod_ID='$prodid'";

    // Execute the update query
    if (mysqli_query($connection, $updateQuery)) {
        echo '<script>alert("Product updated successfully!"); window.location.href = "products.html";</script>';
    } else {
        echo '<script>alert("Error updating product: ' . mysqli_error($connection) . '"); window.location.href = "products.html";</script>';
    }
}

// Close the database connection
mysqli_close($connection);

?>
