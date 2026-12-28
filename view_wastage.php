<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

// Get wastage records
$sql = "SELECT * FROM flower_wastage
        WHERE shop_owner_id = ?
        ORDER BY wastage_date DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Calculate total financial loss
$loss_sql = "SELECT SUM(total_loss) AS total_loss
             FROM flower_wastage
             WHERE shop_owner_id = ?";

$loss_stmt = mysqli_prepare($conn, $loss_sql);
mysqli_stmt_bind_param($loss_stmt, "i", $shop_owner_id);
mysqli_stmt_execute($loss_stmt);

$loss_result = mysqli_stmt_get_result($loss_stmt);
$loss_row = mysqli_fetch_assoc($loss_result);

$total_loss = $loss_row['total_loss'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wastage Records - FreshBloom</title>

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
            max-width: 1150px;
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
            max-width: 420px;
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
            min-width: 850px;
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

    <h1>FreshBloom</h1>

    <p class="subtitle">Flower Wastage Records</p>

    <div class="summary-card">

        <h3>Total Financial Loss</h3>

        <p class="total">
            Rs. <?php echo number_format($total_loss, 2); ?>
        </p>

    </div>

    <div class="table-card">

        <table>

            <tr>
                <th>Wastage ID</th>
                <th>Flower Name</th>
                <th>Quantity Wasted</th>
                <th>Reason</th>
                <th>Cost Per Flower</th>
                <th>Total Loss</th>
                <th>Wastage Date</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['wastage_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td><?php echo $row['quantity_wasted']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['wastage_reason']); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($row['cost_per_flower'], 2); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($row['total_loss'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['wastage_date']); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty">
                        No wastage records found.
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