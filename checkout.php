<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Project - Checkout & Shipping</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background-color: #f3e5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); max-width: 900px; margin: auto; }
        h2, h4 { color: #4a148c; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ce93d8; border-radius: 8px; box-sizing: border-box; }
        button { background-color: #9c27b0; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; margin-top: 10px; }
        .nav { margin-bottom: 20px; text-align: center; }
        .nav a { text-decoration: none; color: #9c27b0; font-weight: bold; margin: 0 10px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php">Customers</a> | <a href="seller.php">Sellers</a> | <a href="product.php">Products</a> | <a href="order.php">Orders</a> | <strong>Checkout</strong>
        </div>

        <h2>Finalize Transaction</h2>
        <form method="POST" action="insert_checkout.php">
            <label>Select Pending Order ID:</label>
            <select name="ord_id" required>
                <option value=""> Choose Order </option>
                <?php
                $orders = mysqli_query($conn, "SELECT Ord_ID, Ord_Total_Amount FROM Orders");
                while($o = mysqli_fetch_assoc($orders)) {
                    echo "<option value='{$o['Ord_ID']}'>Order #{$o['Ord_ID']} (Total: ₱{$o['Ord_Total_Amount']})</option>";
                }
                ?>
            </select>

            <div class="grid">
                <div>
                    <h4>Payment Details</h4>
                    <input type="number" name="pymt_id" placeholder="Payment ID" required>
                    <select name="method" required>
                        <option value="GCash">GCash</option>
                        <option value="Maya">Maya</option>
                        <option value="COD">Cash on Delivery</option>
                        <option value="Credit Card">Credit Card</option>
                    </select>
                </div>

                <div>
                    <h4>Shipping Details</h4>
                    <input type="number" name="ship_id" placeholder="Shipment ID" required>
                    <input type="text" name="courier" placeholder="Courier (J&T, Flash, NinjaVan)" required>
                    <input type="text" name="tracking" placeholder="Tracking Number" required>
                </div>
            </div>
            
            <button type="submit" name="submit">CONFIRM PAYMENT & SHIPMENT</button>
        </form>
    </div>
</body>
</html>