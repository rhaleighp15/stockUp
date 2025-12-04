<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stockup";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['supplier_ids'])) {
    $supplierIds = explode(",", mysqli_real_escape_string($conn, $_POST['supplier_ids']));
    $supplierIds = array_map('intval', $supplierIds); // Ensure IDs are integers

    // Create placeholders for the prepared statement
    $placeholders = implode(',', array_fill(0, count($supplierIds), '?'));

    // Prepare and execute the delete statement
    $stmt = mysqli_prepare($conn, "DELETE FROM suppliers WHERE supplier_id IN ($placeholders)");

    // Bind the parameters dynamically
    mysqli_stmt_bind_param($stmt, str_repeat('i', count($supplierIds)), ...$supplierIds);

    if (mysqli_stmt_execute($stmt)) {
        echo "Selected suppliers were deleted successfully.";
    } else {
        echo "Error deleting suppliers: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

// Redirect back to the supplier list page after deletion
header("Location: supplier.php");
exit();
?>
