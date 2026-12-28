 
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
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

    <title>Supplier Dashboard - FreshBloom</title>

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
            padding: 40px 6%;
        }

        .welcome {
            margin-bottom: 35px;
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
            gap: 22px;
        }

        .dashboard-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            border-top: 4px solid #d63384;
        }

        .dashboard-card h3 {
            color: #444;
            margin-bottom: 15px;
            font-size: 19px;
        }

        .dashboard-card p {
            color: #777;
            line-height: 1.6;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .dashboard-card a {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 11px 18px;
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
            margin-top: 50px;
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
        <h2>Supplier Dashboard</h2>
        <p>Hello, <?php echo $full_name; ?>! Welcome to your dashboard.</p>
    </div>

    <h2 class="section-title">Supplier Management</h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Add New Product</h3>
            <p>Add new flowers and update your available products.</p>
            <a href="add_product.php">Add Product</a>
        </div>

        <div class="dashboard-card">
            <h3>My Products</h3>
            <p>View and manage your flower products and stock levels.</p>
            <a href="view_products.php">View Products</a>
        </div>

        <div class="dashboard-card">
            <h3>My Profile</h3>
            <p>View and manage your supplier profile information.</p>
            <a href="supplier_profile.php">View Profile</a>
        </div>

        <div class="dashboard-card">
            <h3>Customer Orders</h3>
            <p>View incoming orders and update their order status.</p>
            <a href="supplier_orders.php">View Orders</a>
        </div>

    </div>

</div>

<footer>
    <p>© 2026 FreshBloom. All Rights Reserved.</p>
</footer>

</body>
</html>
