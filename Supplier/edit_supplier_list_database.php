<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "stockup";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) { 
    die("Connection failed: " . mysqli_connect_error());
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 
    $supplier_id = mysqli_real_escape_string($conn, $_POST['supplier_id']);
    $supplierName = mysqli_real_escape_string($conn, $_POST['supplierName']);
    $supplierAddress = mysqli_real_escape_string($conn, $_POST['supplierAddress']);
    $supplierContact = mysqli_real_escape_string($conn, $_POST['supplierContact']);
    $supplierEmail = mysqli_real_escape_string($conn, $_POST['supplierEmail']);
    $confirmation = mysqli_real_escape_string($conn, $_POST['confirmation']);

  
    $query = "UPDATE suppliers SET supplier_name = '$supplierName', supplier_address = '$supplierAddress', supplier_contact_no = '$supplierContact', supplier_email = '$supplierEmail', confirmation = '$confirmation' WHERE supplier_id = '$supplier_id'";

    if (mysqli_query($conn, $query)) {
     
        header("Location: supplier.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

?>
