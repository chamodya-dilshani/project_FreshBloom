 
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$full_name = htmlspecialchars($_SESSION['full_name']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop Owner Dashboard - FreshBloom</title>

<link rel="stylesheet" href="assets/css/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #333;
        }

        header {
            background: #b52b70;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 27px;
        }

        .logout {
            background: white;
            color: #b52b70;
            padding: 10px 22px;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
        }

        .container {
            padding: 35px 6%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #b52b70;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #666;
            font-size: 16px;
        }

        .section-title {
            color: #b52b70;
            margin-bottom: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            border-top: 4px solid #d63384;
        }

        .dashboard-card h3 {
            color: #444;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .dashboard-card p {
            color: #777;
            line-height: 1.5;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .dashboard-card a {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 11px 17px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 14px;
        }

        .dashboard-card a:hover {
            background: #a61e62;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            .container {
                padding: 25px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>FreshBloom</h1>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h2>Shop Owner Dashboard</h2>
        <p>Hello, <?php echo $full_name; ?>! Welcome to your dashboard.</p>
    </div>

    <h2 class="section-title">Product Management</h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Add New Product</h3>
            <p>Add flowers and products to your shop inventory.</p>
            <a href="add_shop_product.php">Add Product</a>
        </div>

        <div class="dashboard-card">
            <h3>My Shop Products</h3>
            <p>View, edit and manage your shop products.</p>
            <a href="view_shop_products.php">View Products</a>
        </div>

        <div class="dashboard-card">
            <h3>Available Flower Products</h3>
            <p>Browse flowers available from suppliers.</p>
            <a href="shop_owner_products.php">Browse Flowers</a>
        </div>

    </div>

    <h2 class="section-title" style="margin-top: 40px;">
        Order Management
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>My Orders</h3>
            <p>View your orders placed with suppliers.</p>
            <a href="my_orders.php">View Orders</a>
        </div>

        <div class="dashboard-card">
            <h3>Customer Orders</h3>
            <p>View and manage orders received from customers.</p>
            <a href="customer_orders.php">View Customer Orders</a>
        </div>

    </div>

    <h2 class="section-title" style="margin-top: 40px;">
        Sales and Reports
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Record Daily Sales</h3>
            <p>Record daily flower sales in your shop.</p>
            <a href="add_sale.php">Add Sales</a>
        </div>

        <div class="dashboard-card">
            <h3>Sales Records</h3>
            <p>View previously recorded sales.</p>
            <a href="view_sales.php">View Sales</a>
        </div>

        <div class="dashboard-card">
            <h3>Sales Report</h3>
            <p>View your total sales income and detailed sales report.</p>
             <a href="sales_report.php">View Report</a>
        </div>

        <div class="dashboard-card">
            <h3>Purchase Report</h3>
            <p>View your supplier purchase information.</p>
            <a href="purchase_report.php">View Report</a>
        </div>

        <div class="dashboard-card">
            <h3>Inventory Report</h3>
            <p>Check your current flower inventory.</p>
            <a href="inventory_report.php">View Report</a>
        </div>

    </div>

    <h2 class="section-title" style="margin-top: 40px;">
        Flower Wastage Management
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Record Flower Wastage</h3>
            <p>Record damaged or wasted flowers.</p>
            <a href="add_wastage.php">Record Wastage</a>
        </div>

        <div class="dashboard-card">
            <h3>Wastage Records</h3>
            <p>View wastage details and financial losses.</p>
            <a href="view_wastage.php">View Records</a>
        </div>

    </div>

    <h2 class="section-title" style="margin-top: 40px;">
        Event Planning and Recommendations
    </h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Plan Event Bulk Orders</h3>
            <p>Plan flower requirements for upcoming events.</p>
            <a href="add_event.php">Plan Event</a>
        </div>

        <div class="dashboard-card">
            <h3>My Event Plans</h3>
            <p>View and manage your event plans.</p>
            <a href="view_events.php">View Events</a>
        </div>

        <div class="dashboard-card">
            <h3>Smart Purchase Recommendations</h3>
            <p>Get purchase recommendations based on stock and sales.</p>
            <a href="purchase_recommendations.php">View Recommendations</a>
        </div>

    </div>

</div>

<footer>
    <p>© 2026 FreshBloom. All Rights Reserved.</p>
</footer>

</body>
</html>
