<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Project - Customer & Address</title>
    <style>
        <style>
    <style>
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        margin: 40px; 
        background-color: #f3e5f5; 
    }
    .container { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
        max-width: 850px; 
        margin: auto; 
    }
    h2, h3, h4 { color: #4a148c; }

    /* Kini para dili ma-squash ang inputs */
    input { 
        width: 100%; 
        padding: 12px; 
        margin: 10px 0; 
        border: 1px solid #ce93d8; 
        border-radius: 8px; 
        display: block; /* Para mag-linya sila paubos */
        box-sizing: border-box; /* Importante ni para dili molapas ang width */
    }

    button { 
        background-color: #9c27b0; 
        color: white; 
        padding: 15px; 
        border: none; 
        border-radius: 8px;
        cursor: pointer; 
        width: 100%; 
        font-weight: bold; 
        font-size: 16px;
        margin-top: 10px;
        transition: 0.3s;
    }
    button:hover { background-color: #7b1fa2; }

    /* Kini para sa imong Table para dili maghuot */
    table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-top: 30px; 
        background: white;
    }
    th, td { 
        border: 1px solid #e1bee7; 
        padding: 15px; 
        text-align: left; 
    }
    th { 
        background-color: #9c27b0; 
        color: white; 
        text-transform: uppercase;
        font-size: 14px;
    }
    tr:nth-child(even) { background-color: #f8f3f9; }
</style>
</style>
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Customer with Address</h2>
        <form method="POST" action="insert.php">
            <h4>Customer Details:</h4>
            <input type="number" name="cust_id" placeholder="Customer ID (Primary Key)" required>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>

            <h4>Address Details:</h4>
            <input type="number" name="add_id" placeholder="Address ID (Primary Key)" required>
            <input type="text" name="address" placeholder="Complete Address" required>
            
            <button type="submit" name="submit">SAVE CUSTOMER & ADDRESS</button>
        </form>

        <hr>

        <h3>Customer Master List</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
            </tr>
            <?php
            // Kani nga Query gi-JOIN ang Customer ug Address tables
            $sql = "SELECT Customer.Cust_ID, Customer.Cust_Name, Customer.Cust_Email, Address.Add_Address 
                    FROM Customer 
                    INNER JOIN Address ON Customer.Cust_ID = Address.Cust_ID";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['Cust_ID']}</td>
                        <td>{$row['Cust_Name']}</td>
                        <td>{$row['Cust_Email']}</td>
                        <td>{$row['Add_Address']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>