<?php
include 'config.php';

if(isset($_POST['submit'])) {
    $ord_id = $_POST['ord_id'];
    
    // Payment Data
    $pymt_id = $_POST['pymt_id'];
    $method  = $_POST['method'];
    
    // Shipment Data
    $ship_id  = $_POST['ship_id'];
    $courier  = $_POST['courier'];
    $tracking = $_POST['tracking'];

    // Kuhaon ang total amount sa order para sa payment record
    $res = mysqli_query($conn, "SELECT Ord_Total_Amount FROM Orders WHERE Ord_ID = $ord_id");
    $odata = mysqli_fetch_assoc($res);
    $amount = $odata['Ord_Total_Amount'];

    // 1. Insert sa Payment Table
    $sql_pay = "INSERT INTO Payment (Pymt_ID, Pymt_Payment_Method, Pymt_Amount, Pymt_Status, Ord_ID) 
                VALUES ('$pymt_id', '$method', '$amount', 'Paid', '$ord_id')";

    // 2. Insert sa Shipment Table
    $sql_ship = "INSERT INTO Shipment (Ship_ID, Ship_Courier, Ship_Tracking_Number, Ship_Delivery_Status, Ord_ID) 
                 VALUES ('$ship_id', '$courier', '$tracking', 'In Transit', '$ord_id')";

    if(mysqli_query($conn, $sql_pay) && mysqli_query($conn, $sql_ship)) {
        // I-update pud nato ang status sa Order Table para "Completed" na
        mysqli_query($conn, "UPDATE Orders SET Ord_Status = 'Completed' WHERE Ord_ID = $ord_id");
        echo "<script>alert('Transaction Finalized! Order is now paid and shipped.'); window.location='order.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>