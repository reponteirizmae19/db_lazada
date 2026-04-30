<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Project - Product Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background-color: #f3e5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); max-width: 900px; margin: auto; }
        h2, h3 { color: #4a148c; text-align: center; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ce93d8; border-radius: 8px; box-sizing: border-box; }
        button { background-color: #9c27b0; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #e1bee7; padding: 12px; text-align: left; }
        th { background-color: #9c27b0; color: white; }
        .nav { margin-bottom: 20px; text-align: center; }
        .nav a { text-decoration: none; color: #9c27b0; font-weight: bold; margin: 0 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php">Customers</a> | <a href="seller.php">Sellers</a> | <strong>Products</strong>
        </div>
        
        <h2>Add New Product</h2>
        <form method="POST" action="insert_product.php">
            <input type="number" name="prod_id" placeholder="Product ID" required>
            <input type="text" name="prod_name" placeholder="Product Name" required>
            <input type="text" name="prod_cat" placeholder="Category (e.g. Fashion, Tech)" required>
            <input type="number" step="0.01" name="price" placeholder="Price (0.00)" required>
            <input type="number" name="stock" placeholder="Stock Quantity" required>
            
            <label>Select Seller:</label>
            <select name="sell_id" required>
                <option value=""> Choose a Seller </option>
                <?php
                // Fetching seller records for the dropdown selection
                $sellers = mysqli_query($conn, "SELECT Sell_ID, Sell_Shop_Name FROM Seller");
                while($s = mysqli_fetch_assoc($sellers)) {
                    echo "<option value='{$s['Sell_ID']}'>{$s['Sell_Shop_Name']} (ID: {$s['Sell_ID']})</option>";
                }
                ?>
            </select>
            
            <button type="submit" name="submit">SAVE PRODUCT</button>
        </form>

        <hr>

        <h3>Product Inventory</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Seller</th>
            </tr>
            <?php
            // Execute JOIN query to link Product and Seller tables for shop name retrieval
            $sql = "SELECT Product.*, Seller.Sell_Shop_Name 
                    FROM Product 
                    JOIN Seller ON Product.Sell_ID = Seller.Sell_ID";
            $result = mysqli_query($conn, $sql);
            
            // Loop through the result set and display records in the table
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['Prod_ID']}</td>
                        <td>{$row['Prod_Name']}</td>
                        <td>{$row['Prod_Category']}</td>
                        <td>₱" . number_format($row['Prod_Price'], 2) . "</td>
                        <td>{$row['Prod_Stock']}</td>
                        <td>{$row['Sell_Shop_Name']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>