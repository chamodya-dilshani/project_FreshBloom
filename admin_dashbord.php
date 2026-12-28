 
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "config/db.php";

// Count total users
$sql = "SELECT COUNT(*) AS total_users FROM users";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_users = $row['total_users'];

// Count suppliers
$sql = "SELECT COUNT(*) AS total_suppliers
        FROM users WHERE role = 'supplier'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_suppliers = $row['total_suppliers'];

// Count shop owners
$sql = "SELECT COUNT(*) AS total_shop_owners
        FROM users WHERE role = 'shop_owner'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_shop_owners = $row['total_shop_owners'];

// Count pending users
$sql = "SELECT COUNT(*) AS total_pending
        FROM users WHERE status = 'pending'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_pending = $row['total_pending'];

// Count all orders
$sql = "SELECT
        (SELECT COUNT(*) FROM orders) +
        (SELECT COUNT(*) FROM customer_orders)
        AS total_orders";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_orders = $row['total_orders'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshBloom - Admin Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">


    <style>
        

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
            margin-bottom: 10px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            border-left: 5px solid #d63384;
        }

        .card h3 {
            color: #666;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .card p {
            color: #b52b70;
            font-size: 30px;
            font-weight: bold;
        }

        .section-title {
            color: #b52b70;
            margin-bottom: 20px;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .management-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .management-card h3 {
            margin-bottom: 15px;
            color: #444;
        }

        .management-card a {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 14px;
        }

        .management-card a:hover {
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
    <div class="logo"> 
        
         <h1> FreshBloom</h1>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h2>Admin Dashboard</h2>
        <p>Welcome, System Admin!</p>
    </div>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $total_users; ?></p>
        </div>

        <div class="card">
            <h3>Total Suppliers</h3>
            <p><?php echo $total_suppliers; ?></p>
        </div>

        <div class="card">
            <h3>Total Shop Owners</h3>
            <p><?php echo $total_shop_owners; ?></p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo $total_orders; ?></p>
        </div>

        <div class="card">
            <h3>Pending Users</h3>
            <p><?php echo $total_pending; ?></p>
        </div>

    </div>

    <h2 class="section-title">Management Sections</h2>

    <div class="management-grid">

        <div class="management-card">
            <h3>Order Management</h3>
            <a href="admin_view_orders.php">View All Orders</a>
        </div>

        <div class="management-card">
            <h3>Flower Categories</h3>
            <a href="manage_categories.php">Manage Categories</a>
        </div>

        <div class="management-card">
            <h3>Supplier Performance</h3>
            <a href="supplier_performance_report.php">
                View Performance Report
            </a>
        </div>

        <div class="management-card">
            <h3>User Management</h3>
            <a href="manage_users.php">Manage Users</a>
        </div>

    </div>

</div>

<footer>
    <p>© 2026 FreshBloom. All Rights Reserved.</p>
</footer>

</body>
</html>
