<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Project - Order Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background-color: #f3e5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); max-width: 1100px; margin: auto; }
        h2, h3 { color: #4a148c; text-align: center; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ce93d8; border-radius: 8px; box-sizing: border-box; }
        button { background-color: #9c27b0; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #e1bee7; padding: 12px; text-align: left; }
        th { background-color: #9c27b0; color: white; }
        .nav { margin-bottom: 20px; text-align: center; }
        .nav a { text-decoration: none; color: #9c27b0; font-weight: bold; margin: 0 10px; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .pending { background: #fff3e0; color: #ef6c00; }
        .completed { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php">Customers</a> | <a href="seller.php">Sellers</a> | <a href="product.php">Products</a> | <strong>Orders</strong> | <a href="checkout.php">Checkout</a>
        </div>
        
        <h2>Create New Order</h2>
        <form method="POST" action="insert_order.php">
            <input type="number" name="ord_id" placeholder="Order ID" required>
            
            <label>Customer:</label>
            <select name="cust_id" required>
                <option value=""> Select Customer </option>
                <?php
                $customers = mysqli_query($conn, "SELECT Cust_ID, Cust_Name FROM Customer");
                while($c = mysqli_fetch_assoc($customers)) {
                    echo "<option value='{$c['Cust_ID']}'>{$c['Cust_Name']} (ID: {$c['Cust_ID']})</option>";
                }
                ?>
            </select>

            <label>Product to Buy:</label>
            <select name="prod_id" required>
                <option value=""> Select Product </option>
                <?php
                $prods = mysqli_query($conn, "SELECT Prod_ID, Prod_Name, Prod_Price FROM Product");
                while($p = mysqli_fetch_assoc($prods)) {
                    echo "<option value='{$p['Prod_ID']}'>{$p['Prod_Name']} - ₱" . number_format($p['Prod_Price'], 2) . "</option>";
                }
                ?>
            </select>

            <input type="number" name="qty" placeholder="Quantity" required>
            <button type="submit" name="submit">PLACE ORDER</button>
        </form>

        <hr>

        <h3>Order History (Detailed)</h3>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Method</th>
                <th>Courier</th>
                <th>Status</th>
            </tr>
            <?php
            // Kini nga SQL gi-fix na nako para ma-include ang OrderDetails Quantity ug status
            $sql = "SELECT Orders.Ord_ID, Orders.Ord_Order_Date, Customer.Cust_Name, 
                           Product.Prod_Name, OrderDetails.Ord_Details_Quantity, Orders.Ord_Total_Amount, 
                           Payment.Pymt_Payment_Method, Shipment.Ship_Courier, Orders.Ord_Status
                    FROM Orders
                    JOIN Customer ON Orders.Cust_ID = Customer.Cust_ID
                    JOIN OrderDetails ON Orders.Ord_ID = OrderDetails.Ord_ID
                    JOIN Product ON OrderDetails.Prod_ID = Product.Prod_ID
                    LEFT JOIN Payment ON Orders.Ord_ID = Payment.Ord_ID
                    LEFT JOIN Shipment ON Orders.Ord_ID = Shipment.Ord_ID";
            
            $result = mysqli_query($conn, $sql);
            
            if (!$result) {
                echo "Error: " . mysqli_error($conn);
            } else {
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = ($row['Ord_Status'] == 'Completed') ? 'completed' : 'pending';
                    echo "<tr>
                            <td>{$row['Ord_ID']}</td>
                            <td>{$row['Ord_Order_Date']}</td>
                            <td>{$row['Cust_Name']}</td>
                            <td>{$row['Prod_Name']}</td>
                            <td>{$row['Ord_Details_Quantity']}</td>
                            <td>₱" . number_format($row['Ord_Total_Amount'], 2) . "</td>
                            <td>" . ($row['Pymt_Payment_Method'] ?? '---') . "</td>
                            <td>" . ($row['Ship_Courier'] ?? '---') . "</td>
                            <td><span class='status-badge $statusClass'>{$row['Ord_Status']}</span></td>
                          </tr>";
                }
            }
            ?>
        </table>
    </div>
</body>
</html>