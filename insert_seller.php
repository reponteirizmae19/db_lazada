<?php
include 'config.php';

if(isset($_POST['submit'])) {
    $id      = $_POST['sell_id'];
    $shop    = $_POST['shop_name'];
    $license = $_POST['license'];
    $rating  = $_POST['rating'];

    $sql = "INSERT INTO Seller (Sell_ID, Sell_Shop_Name, Sell_Business_License, Sell_Rating) 
            VALUES ('$id', '$shop', '$license', '$rating')";

    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Seller Registered!'); window.location='seller.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>