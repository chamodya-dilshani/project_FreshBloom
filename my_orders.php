<?php
session_start();
include "config/db.php";

// Check shop owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

// Get orders placed by this shop owner
$sql = "SELECT orders.*, products.flower_name,
        users.full_name AS supplier_name
        FROM orders
        JOIN products ON orders.product_id = products.product_id
        JOIN users ON orders.supplier_id = users.user_id
        WHERE orders.shop_owner_id = ?
        ORDER BY orders.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders - FreshBloom</title>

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
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #b52b70;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #d63384;
            color: white;
            padding: 14px 10px;
            text-align: center;
        }

        td {
            padding: 13px 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #fff5f8;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            color: #856404;
            background: #fff3cd;
        }

        .approved {
            color: #218838;
            background: #e2f5e8;
        }

        .rejected {
            color: #d62828;
            background: #ffe5e5;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            color: #a61e62;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 12px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">My Supplier Orders</p>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Order ID</th>
                <th>Flower Name</th>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['order_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['supplier_name']); ?>
                        </td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td>
                            Rs. <?php echo number_format($row['total_price'], 2); ?>
                        </td>

                        <td>
                            <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['created_at']); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty-message">
                        You have not placed any orders yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="shop_owner_dashbord.php" class="back-link">
        ← Back to Shop Owner Dashboard
    </a>

</div>

</body>
</html>