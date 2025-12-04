<?php
// editdatabase.php

$connection = mysqli_connect("localhost", "root", "", "stockup");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_ID'])) {
    $order_ID = $_POST['order_ID'];
    $customerName = mysqli_real_escape_string($connection, $_POST['customerName']);
    $customerEmail = mysqli_real_escape_string($connection, $_POST['customerEmail']);
    $new_order_quantity = (int)$_POST['order_quantity'];


    $orderQuery = "SELECT order_quantity, prod_ID FROM orders WHERE order_ID = '$order_ID'";
    $orderResult = mysqli_query($connection, $orderQuery);
    $orderData = mysqli_fetch_assoc($orderResult);

    if ($orderData) {
        $old_order_quantity = $orderData['order_quantity'];
        $prod_ID = $orderData['prod_ID'];


        $quantity_difference = $new_order_quantity - $old_order_quantity;

        // Update the orders table
        $updateOrderQuery = "UPDATE orders SET customerName = '$customerName', customerEmail = '$customerEmail', order_quantity = $new_order_quantity WHERE order_ID = '$order_ID'";
        if (mysqli_query($connection, $updateOrderQuery)) {

            // Update available stocks in products table
            $updateStockQuery = "UPDATE products SET available_stocks = available_stocks - $quantity_difference WHERE prod_ID = '$prod_ID'";
            if (mysqli_query($connection, $updateStockQuery)) {
                echo '<script>alert("Order and stock updated successfully!"); window.location.href = "../Orders/orders.html";</script>';
            } else {
                echo '<script>alert("Error updating stock: ' . mysqli_error($connection) . '"); window.location.href = "../Orders/orders.html";</script>';
            }
        } else {
            echo '<script>alert("Error updating order: ' . mysqli_error($connection) . '"); window.location.href = "../Orders/orders.html";</script>';
        }
    } else {
        echo '<script>alert("Order not found!"); window.location.href = "../Orders/orders.html";</script>';
    }
}

mysqli_close($connection);
?>
