<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lazada Marketplace | Browse</title>
    <style>
        :root {
            --primary-purple: #4a148c;
            --light-lilac: #f3e5f5;
            --accent-purple: #9c27b0;
            --bg-gray: #f8f9fa;
        }
        body { font-family: 'Inter', 'Segoe UI', sans-serif; background: var(--bg-gray); margin: 0; padding: 0; }
        
        /* Navbar & Search Header */
        .navbar { background: #ffffff; padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); text-align: center; position: sticky; top: 0; z-index: 100; border-bottom: 3px solid var(--primary-purple); }
        .navbar h2 { color: var(--primary-purple); margin: 0 0 15px 0; font-weight: 800; letter-spacing: 1px; }
        
        #searchInput { 
            width: 50%; padding: 12px 25px; border: 2px solid var(--light-lilac); border-radius: 30px; 
            outline: none; font-size: 1rem; transition: 0.3s; background-color: var(--bg-gray);
        }
        #searchInput:focus { border-color: var(--primary-purple); background-color: white; box-shadow: 0 0 10px rgba(74, 20, 140, 0.1); }

        /* Container */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); 
            gap: 25px; 
        }

        /* Product Cards - Purple Styled */
        .product-card { 
            background: white; border-radius: 15px; overflow: hidden; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.03); transition: 0.3s; 
            border: 1px solid #eee; display: flex; flex-direction: column;
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(74, 20, 140, 0.1); }
        
        .img-area { height: 200px; background: var(--light-lilac); display: flex; align-items: center; justify-content: center; font-size: 4rem; }
        
        .card-body { padding: 20px; flex-grow: 1; text-align: left; }
        .card-body h3 { font-size: 1.1rem; margin: 0 0 10px 0; color: #333; min-height: 45px; }
        .price { color: var(--primary-purple); font-size: 1.4rem; font-weight: 800; margin: 10px 0; }
        .stock { font-size: 0.85rem; color: #888; margin-bottom: 15px; }

        .buy-btn { 
            background: var(--primary-purple); color: white; border: none; padding: 15px; 
            font-weight: bold; cursor: pointer; border-radius: 0 0 15px 15px; transition: 0.2s;
            text-transform: uppercase; letter-spacing: 1px;
        }
        .buy-btn:hover { background: var(--accent-purple); }
        
        #noResults { display: none; text-align: center; color: var(--primary-purple); padding: 50px; font-weight: 500; }
    </style>
</head>
<body>

    </head>
<body>

    <div class="navbar">
        <h2>Lazada Marketplace</h2>
        <input type="text" id="searchInput" placeholder="Search...">
    </div>

    <div class="container">
        <div class="product-grid" id="productGrid">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM Product");
            while($row = mysqli_fetch_assoc($query)) {
                ?>
                <div class="product-card">
                    <div class="img-area">📦</div>
                    <div class="card-body">
                        <h3><?php echo $row['Prod_Name']; ?></h3>
                        <div class="price">₱<?php echo number_format($row['Prod_Price'], 2); ?></div>
                        <div class="stock">Stock: <?php echo $row['Prod_Stock']; ?></div>
                    </div>
                    <button class="buy-btn" onclick="addToCart('<?php echo $row['Prod_Name']; ?>')">
                        Add to Cart
                    </button>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <script>
        function addToCart(productName) {
            alert(productName + " has been added to your shopping cart!");
            window.location.href = "checkout.php"; 
        }

        // I-apil sab diri imong filter function para sa search bar
    </script>

</body>
</html>