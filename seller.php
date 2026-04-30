<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Project - Seller Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background-color: #f3e5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); max-width: 850px; margin: auto; }
        h2, h3 { color: #4a148c; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ce93d8; border-radius: 8px; box-sizing: border-box; }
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
            <a href="index.php">← Customers</a> | <strong>Sellers</strong>
        </div>
        
        <h2>Register New Seller</h2>
        <form method="POST" action="insert_seller.php">
            <input type="number" name="sell_id" placeholder="Seller ID" required>
            <input type="text" name="shop_name" placeholder="Shop Name" required>
            <input type="text" name="license" placeholder="Business License Number" required>
            <input type="number" step="0.1" name="rating" placeholder="Initial Rating (e.g., 5.0)" required>
            <button type="submit" name="submit">SAVE SELLER</button>
        </form>

        <hr>

        <h3>Seller List</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Shop Name</th>
                <th>License</th>
                <th>Rating</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM Seller");
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['Sell_ID']}</td>
                        <td>{$row['Sell_Shop_Name']}</td>
                        <td>{$row['Sell_Business_License']}</td>
                        <td>{$row['Sell_Rating']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>