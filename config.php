<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "db_lazada";

// Paghimo sa connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check kung okay ba
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>