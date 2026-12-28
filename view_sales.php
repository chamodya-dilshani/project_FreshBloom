<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

// Get sales records
$sql = "SELECT * FROM sales
        WHERE shop_owner_id = ?
        ORDER BY sale_date DESC, sale_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Calculate total sales
$total_sql = "SELECT SUM(total_amount) AS total_sales
              FROM sales
              WHERE shop_owner_id = ?";

$total_stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($total_stmt, "i", $shop_owner_id);
mysqli_stmt_execute($total_stmt);

$total_result = mysqli_stmt_get_result($total_stmt);
$total_row = mysqli_fetch_assoc($total_result);

$total_sales = $total_row['total_sales'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Sales - FreshBloom</title>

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
            padding: 35px 15px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #b52b70;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            max-width: 400px;
            margin: 0 auto 30px;
            padding: 25px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }

        .summary-card h3 {
            color: #777;
            margin-bottom: 12px;
        }

        .total {
            color: #d63384;
            font-size: 28px;
            font-weight: bold;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #d63384;
            color: white;
            padding: 14px;
            text-align: center;
        }

        td {
            padding: 13px;
            text-align: center;
            border-bottom: 1px solid #f3dce5;
        }

        tr:hover td {
            background: #fff5f8;
        }

        .empty {
            color: #888;
            padding: 25px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: #d63384;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
        }

        .back-link:hover {
            background: #a61e62;
        }

        .center {
            text-align: center;
        }

        @media (max-width: 600px) {
            .table-card {
                padding: 15px;
            }

            .total {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1> FreshBloom</h1>

    <p class="subtitle">My Daily Sales Records</p>

    <div class="summary-card">
        <h3>Total Sales Income</h3>

        <p class="total">
            Rs. <?php echo number_format($total_sales, 2); ?>
        </p>
    </div>

    <div class="table-card">

        <table>

            <tr>
                <th>Sale ID</th>
                <th>Flower Name</th>
                <th>Quantity Sold</th>
                <th>Unit Price</th>
                <th>Total Amount</th>
                <th>Sale Date</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['sale_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td>
                            Rs. <?php echo number_format($row['unit_price'], 2); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($row['total_amount'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['sale_date']); ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" class="empty">
                        No sales records found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div class="center">
        <a href="shop_owner_dashbord.php" class="back-link">
            ← Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>