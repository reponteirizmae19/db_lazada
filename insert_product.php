<?php
include 'config.php';

if(isset($_POST['submit'])) {
    $id    = $_POST['prod_id'];
    $name  = $_POST['prod_name'];
    $cat   = $_POST['prod_cat'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $sell  = $_POST['sell_id'];

    $sql = "INSERT INTO Product (Prod_ID, Prod_Name, Prod_Category, Prod_Price, Prod_Stock, Sell_ID) 
            VALUES ('$id', '$name', '$cat', '$price', '$stock', '$sell')";

    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Product Added to Inventory!'); window.location='product.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>