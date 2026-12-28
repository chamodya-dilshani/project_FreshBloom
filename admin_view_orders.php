<?php
session_start();
include "config/db.php";

// Check Admin login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get Supplier Orders
$sql = "SELECT orders.*,
        shop_owner.full_name AS shop_owner_name,
        supplier.full_name AS supplier_name,
        products.flower_name
        FROM orders
        JOIN users AS shop_owner
        ON orders.shop_owner_id = shop_owner.user_id
        JOIN users AS supplier
        ON orders.supplier_id = supplier.user_id
        JOIN products
        ON orders.product_id = products.product_id
        ORDER BY orders.order_id DESC";

$supplier_result = mysqli_query($conn, $sql);

// Get Customer Orders
$sql = "SELECT customer_orders.*,
        customer.full_name AS customer_name,
        shop_owner.full_name AS shop_owner_name,
        shop_owner_products.flower_name
        FROM customer_orders
        JOIN users AS customer
        ON customer_orders.customer_id = customer.user_id
        JOIN users AS shop_owner
        ON customer_orders.shop_owner_id = shop_owner.user_id
        JOIN shop_owner_products
        ON customer_orders.product_id = shop_owner_products.product_id
        ORDER BY customer_orders.order_id DESC";

$customer_result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Orders | FreshBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            padding: 35px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #c2185b;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .order-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
            overflow-x: auto;
        }

        .order-card h2 {
            color: #c2185b;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .description {
            color: #888;
            margin-bottom: 20px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 14px 12px;
            text-align: left;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #f3dce5;
            color: #444;
        }

        tr:hover {
            background: #fff5f8;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #888;
            background: #fff5f8;
            border-radius: 10px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 5px;
            padding: 12px 20px;
            background: #fce4ec;
            color: #c2185b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #f8bbd0;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .order-card {
                padding: 15px;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>FreshBloom</h1>
        <p>Order Management Overview</p>
    </div>

    <!-- Supplier Orders -->
    <div class="order-card">

        <h2>Supplier Orders</h2>
        <p class="description">Shop Owner to Supplier</p>

        <?php if (mysqli_num_rows($supplier_result) > 0) { ?>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Shop Owner</th>
                <th>Supplier</th>
                <th>Flower</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($supplier_result)) { ?>

            <tr>
                <td><?php echo $row['order_id']; ?></td>

                <td><?php echo htmlspecialchars($row['shop_owner_name']); ?></td>

                <td><?php echo htmlspecialchars($row['supplier_name']); ?></td>

                <td><?php echo htmlspecialchars($row['flower_name']); ?></td>

                <td><?php echo $row['quantity']; ?></td>

                <td>Rs. <?php echo number_format((float)$row['total_price'], 2); ?></td>

                <td>
                    <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                    </span>
                </td>

                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                No supplier orders available.
            </div>

        <?php } ?>

    </div>

    <!-- Customer Orders -->
    <div class="order-card">

        <h2>Customer Orders</h2>
        <p class="description">Customer to Shop Owner</p>

        <?php if (mysqli_num_rows($customer_result) > 0) { ?>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Shop Owner</th>
                <th>Flower</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($customer_result)) { ?>

            <tr>
                <td><?php echo $row['order_id']; ?></td>

                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>

                <td><?php echo htmlspecialchars($row['shop_owner_name']); ?></td>

                <td><?php echo htmlspecialchars($row['flower_name']); ?></td>

                <td><?php echo $row['quantity']; ?></td>

                <td>Rs. <?php echo number_format((float)$row['total_price'], 2); ?></td>

                <td>
                    <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                    </span>
                </td>

                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                No customer orders available.
            </div>

        <?php } ?>

    </div>

    <a href="admin_dashbord.php" class="back-btn">
        ← Back to Admin Dashboard
    </a>

</div>

</body>
</html>
