<?php
// supplier_database.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $supplier_name = $_POST['supplier_name'];
    $supplier_address = $_POST['supplier_address'];
    $supplier_contact_no = $_POST['supplier_contact_no'];
    $supplier_email = $_POST['supplier_email'];

    // Insert query to save supplier data
    $sql = "INSERT INTO suppliers (supplier_name, supplier_address, supplier_contact_no, supplier_email)
            VALUES ('$supplier_name', '$supplier_address', '$supplier_contact_no', '$supplier_email')";

    if (mysqli_query($conn, $sql)) {
        // If the insertion is successful, redirect back to the supplier page with a success message
        echo "<script>
                alert('Supplier successfully registered!');
                window.location.href = 'supplier.php'; 
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
