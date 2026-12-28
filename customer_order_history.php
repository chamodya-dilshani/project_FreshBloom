<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['user_id'];

$sql = "SELECT customer_orders.*,
        shop_owner_products.flower_name,
        users.full_name AS shop_owner_name
        FROM customer_orders
        JOIN shop_owner_products
        ON customer_orders.product_id = shop_owner_products.product_id
        JOIN users
        ON customer_orders.shop_owner_id = users.user_id
        WHERE customer_orders.customer_id = ?
        ORDER BY customer_orders.order_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Order History | FreshBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #c2185b;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
            overflow-x: auto;
        }

        .table-title {
            color: #c2185b;
            font-size: 22px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 14px 10px;
            text-align: left;
        }

        td {
            padding: 14px 10px;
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
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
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

            .table-card {
                padding: 15px;
            }

            .header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>FreshBloom</h1>
        <p>Track Your Flower Orders</p>
    </div>

    <div class="table-card">

        <h2 class="table-title">My Order History</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Flower Name</th>
                <th>Shop Owner</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['order_id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($row['flower_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['shop_owner_name']); ?>
                </td>

                <td><?php echo $row['quantity']; ?></td>

                <td>
                    Rs. <?php echo number_format((float)$row['total_price'], 2); ?>
                </td>

                <td>
                    <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                    </span>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['created_at']); ?>
                </td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                You have not placed any orders yet.
            </div>

        <?php } ?>

    </div>

    <a href="customer.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
