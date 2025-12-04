<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "stockup"; 


$conn2 = mysqli_connect($servername, $username, $password, $dbname);


if (!$conn2) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
