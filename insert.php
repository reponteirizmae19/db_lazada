<?php
include 'config.php';

if(isset($_POST['submit'])) {
    // Data gikan sa form
    $cust_id = $_POST['cust_id'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    
    $add_id  = $_POST['add_id'];
    $address = $_POST['address'];

    // SQL 1: Insert sa Customer Table
    $sql_cust = "INSERT INTO Customer (Cust_ID, Cust_Name, Cust_Email, Cust_Phone_Number) 
                 VALUES ('$cust_id', '$name', '$email', '$phone')";

    if(mysqli_query($conn, $sql_cust)) {
        // SQL 2: Insert sa Address Table (dapat match ang Cust_ID!)
        $sql_add = "INSERT INTO Address (Add_ID, Cust_ID, Add_Address) 
                    VALUES ('$add_id', '$cust_id', '$address')";
        
        if(mysqli_query($conn, $sql_add)) {
            echo "<script>alert('Success! Customer and Address are linked!'); window.location='index.php';</script>";
        } else {
            echo "Error sa Address: " . mysqli_error($conn);
        }
    } else {
        echo "Error sa Customer: " . mysqli_error($conn);
    }
}
?>