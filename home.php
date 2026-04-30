<?php date_default_timezone_set('Asia/Manila'); 
include 'config.php'; 

// Database Analytics Retrieval
$countCust = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM Customer"))['total'];
$countProd = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM Product"))['total'];
$totalSales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(Ord_Total_Amount) as total FROM Orders WHERE Ord_Status='Completed'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management Console | Enterprise Portal</title>
    <style>
        :root {
            --sidebar-bg: #4a148c; /* Deep Purple */
            --sidebar-hover: #6a1b9a;
            --accent: #e1bee7; /* Soft Lilac */
            --highlight: #ba68c8; /* Medium Orchid */
            --bg-main: #f3e5f5; /* Very Light Lilac */
            --card-white: #ffffff;
            --text-dark: #311b92;
            --text-muted: #7b1fa2;
        }
        body { font-family: 'Inter', 'Segoe UI', sans-serif; margin: 0; background-color: var(--bg-main); display: flex; color: var(--text-dark); }
        
        /* Sidebar Navigation */
        .sidebar { width: 280px; background: var(--sidebar-bg); height: 100vh; color: #f8fafc; padding: 30px 20px; position: fixed; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar h1 { font-size: 1.4rem; color: var(--accent); margin-bottom: 40px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid var(--sidebar-hover); padding-bottom: 10px; }
        .sidebar a { display: flex; align-items: center; color: var(--accent); text-decoration: none; padding: 12px 15px; margin: 8px 0; border-radius: 8px; transition: all 0.2s ease; font-size: 0.95rem; }
        .sidebar a:hover { background: var(--sidebar-hover); color: #ffffff; }
        .sidebar a.active { background: #ffffff; color: var(--sidebar-bg); font-weight: 600; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }

        /* Main Workspace */
        .main-workspace { margin-left: 320px; padding: 50px; width: calc(100% - 320px); }
        .header h2 { font-size: 2rem; margin: 0; font-weight: 800; color: var(--sidebar-bg); }
        
        /* Analytics Grid */
        .analytics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin: 40px 0; }
        .stat-card { background: var(--card-white); padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid var(--highlight); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h4 { margin: 0; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card p { margin: 10px 0 0; font-size: 2.2rem; font-weight: 800; color: var(--sidebar-bg); }

        .action-hub { background: var(--card-white); padding: 40px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .action-hub h3 { margin-top: 0; font-size: 1.2rem; color: var(--sidebar-bg); }
        .status-dot { height: 10px; width: 10px; background-color: #22c55e; border-radius: 50%; display: inline-block; margin-right: 10px; box-shadow: 0 0 8px #22c55e; }
        hr { border: 0; border-top: 1px solid var(--bg-main); margin: 25px 0; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h1>Lazada Console</h1>
        <nav>
            <a href="home.php" class="active">Dashboard Overview</a>
            <a href="index.php">Customer Registry</a>
            <a href="seller.php">Vendor Portfolio</a>
            <a href="product.php">Inventory Assets</a>
            <a href="order.php">Order Queue</a>
            <a href="checkout.php">Payment Settlement</a>
        </nav>
    </aside>

    <main class="main-workspace">
        <header class="header">
            <h2>Welcome back, Administrator!</h2>
            <p style="color: var(--text-muted);">Operational insights and database management portal.</p>
        </header>

        <section class="analytics-grid">
            <div class="stat-card">
                <h4>Total Client Base</h4>
                <p><?php echo $countCust; ?></p>
            </div>
            <div class="stat-card">
                <h4>Managed Inventory</h4>
                <p><?php echo $countProd; ?></p>
            </div>
            <div class="stat-card">
                <h4>Gross Revenue</h4>
                <p>₱<?php echo number_format($totalSales, 2); ?></p>
            </div>
        </section>

        <section class="action-hub">
            <h3><span class="status-dot"></span> System Status: Fully Operational</h3>
            <p style="color: var(--text-muted); line-height: 1.6;">Navigate through the core modules using the sidebar to oversee your e-commerce operations. Your current data is synced with the <strong>db_reponte</strong> data source.</p>
            <hr>
            <div style="display: flex; gap: 15px; color: var(--text-muted); font-size: 0.85rem;">
                <span>Server: <strong>Localhost</strong></span> | <span>Security: <strong>Active</strong></span> | <span>Sync: <strong><?php echo date("h:i A"); ?></strong></span>
            </div>
        </section>
    </main>

</body>
</html>