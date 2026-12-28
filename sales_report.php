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
$sql = "SELECT *
        FROM sales
        WHERE shop_owner_id = ?
        ORDER BY sale_date DESC, sale_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Calculate total sales income
$total_sql = "SELECT SUM(total_amount) AS total_income
              FROM sales
              WHERE shop_owner_id = ?";

$total_stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($total_stmt, "i", $shop_owner_id);
mysqli_stmt_execute($total_stmt);

$total_result = mysqli_stmt_get_result($total_stmt);
$total_row = mysqli_fetch_assoc($total_result);

$total_income = $total_row['total_income'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sales Report - FreshBloom</title>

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
            padding: 40px 20px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 35px;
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

        .summary-card {
            background: #fff0f6;
            border-left: 5px solid #d63384;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .summary-card h3 {
            color: #8f245a;
            margin-bottom: 10px;
        }

        .total {
            font-size: 27px;
            font-weight: bold;
            color: #d63384;
        }

        .table-wrapper {
            width: 100%;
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
            padding: 15px 12px;
            text-align: left;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0dce6;
        }

        tr:hover {
            background: #fff8fb;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .back-link {
            display: block;
            width: fit-content;
            margin: 30px auto 0;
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

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .container {
                padding: 22px 15px;
            }

            h1 {
                font-size: 23px;
            }

            .total {
                font-size: 23px;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">Shop Owner Sales Report</p>

    <div class="summary-card">

        <h3>Total Sales Income</h3>

        <p class="total">
            Rs. <?php echo number_format($total_income, 2); ?>
        </p>

    </div>

    <div class="table-wrapper">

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

                        <td>
                            <?php echo $row['sale_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td>
                            <?php echo (int)$row['quantity']; ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($row['unit_price'], 2); ?>
                        </td>

                        <td>
                            <strong>
                                Rs. <?php echo number_format($row['total_amount'], 2); ?>
                            </strong>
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

    <a href="shop_owner_dashbord.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
