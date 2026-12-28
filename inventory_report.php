 
<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

// Get inventory records
$sql = "SELECT
            p.product_id,
            p.flower_name,
            c.category_name,
            p.quantity,
            p.price,
            (p.quantity * p.price) AS stock_value
        FROM shop_owner_products p
        LEFT JOIN categories c
            ON p.category_id = c.category_id
        WHERE p.shop_owner_id = ?
        ORDER BY p.flower_name ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Calculate total stock value
$total_sql = "SELECT COALESCE(SUM(quantity * price), 0) AS total_stock_value
              FROM shop_owner_products
              WHERE shop_owner_id = ?";

$total_stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($total_stmt, "i", $shop_owner_id);
mysqli_stmt_execute($total_stmt);

$total_result = mysqli_stmt_get_result($total_stmt);
$total_row = mysqli_fetch_assoc($total_result);

$total_stock_value = $total_row['total_stock_value'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventory Report - FreshBloom</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            padding: 30px 15px;
            color: #444;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #c2185b;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            max-width: 450px;
            margin: 0 auto 30px;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .summary-card h3 {
            color: #777;
            margin-bottom: 12px;
        }

        .total {
            color: #c2185b;
            font-size: 28px;
            font-weight: bold;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 13px;
            text-align: center;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #fff0f5;
        }

        .stock-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .low-stock {
            background: #f8d7da;
            color: #721c24;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .empty {
            padding: 25px;
            color: #888;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background: #e91e63;
            color: white;
            padding: 11px 22px;
            text-decoration: none;
            border-radius: 7px;
        }

        .back-btn:hover {
            background: #c2185b;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .total {
                font-size: 23px;
            }

            .table-container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🌸 FreshBloom</h1>

    <h2 style="text-align:center; color:#c2185b; margin-bottom:10px;">
        Inventory Report
    </h2>

    <p class="subtitle">
        View your current flower stock and inventory value.
    </p>

    <div class="summary-card">
        <h3>Total Stock Value</h3>

        <div class="total">
            Rs. <?php echo number_format($total_stock_value, 2); ?>
        </div>
    </div>

    <div class="table-container">

        <table>
            <tr>
                <th>Product ID</th>
                <th>Flower Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Unit Price</th>
                <th>Total Stock Value</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['product_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['category_name'] ?? 'Not Assigned'); ?>
                        </td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td>
                            Rs. <?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($row['stock_value'], 2); ?>
                        </td>

                        <td>
                            <?php if ($row['quantity'] <= 5) { ?>

                                <span class="stock-status low-stock">
                                    Low Stock
                                </span>

                            <?php } else { ?>

                                <span class="stock-status available">
                                    Stock Available
                                </span>

                            <?php } ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty">
                        No inventory records found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div style="text-align:center;">
        <a href="shop_owner_dashbord.php" class="back-btn">
            Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
