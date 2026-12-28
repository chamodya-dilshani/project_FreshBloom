
<?php
session_start();
include "config/db.php";

// Check Admin Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get Supplier Performance Details
$sql = "SELECT
            u.user_id,
            u.full_name,
            u.email,
            COUNT(o.order_id) AS total_orders,

            SUM(CASE WHEN o.status = 'approved'
                THEN 1 ELSE 0 END) AS approved_orders,

            SUM(CASE WHEN o.status = 'rejected'
                THEN 1 ELSE 0 END) AS rejected_orders,

            SUM(CASE WHEN o.status = 'pending'
                THEN 1 ELSE 0 END) AS pending_orders,

            COALESCE(SUM(
                CASE WHEN o.status = 'approved'
                THEN o.total_price ELSE 0 END
            ), 0) AS approved_purchase_value,

            COALESCE(SUM(
                CASE WHEN o.status = 'approved'
                THEN o.quantity ELSE 0 END
            ), 0) AS supplied_quantity

        FROM users u
        LEFT JOIN orders o
            ON u.user_id = o.supplier_id

        WHERE u.role = 'supplier'
        AND u.status = 'approved'

        GROUP BY u.user_id, u.full_name, u.email";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Supplier Performance Report - FreshBloom</title>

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
            max-width: 1200px;
            margin: auto;
        }

        h1, h2 {
            text-align: center;
            color: #c2185b;
        }

        h1 {
            margin-bottom: 10px;
        }

        h2 {
            margin-bottom: 12px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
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
            min-width: 1050px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 13px;
            text-align: center;
            white-space: nowrap;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #fff0f5;
        }

        .approved {
            color: #155724;
            font-weight: bold;
        }

        .rejected {
            color: #721c24;
            font-weight: bold;
        }

        .pending {
            color: #856404;
            font-weight: bold;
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

            .table-container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <h2>Supplier Performance Report</h2>

    <p class="subtitle">
        View supplier order details and performance.
    </p>

    <div class="table-container">

        <table>
            <tr>
                <th>Supplier Name</th>
                <th>Email</th>
                <th>Total Orders</th>
                <th>Approved Orders</th>
                <th>Rejected Orders</th>
                <th>Pending Orders</th>
                <th>Supplied Quantity</th>
                <th>Approved Purchase Value</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td><?php echo $row['total_orders']; ?></td>

                        <td class="approved">
                            <?php echo $row['approved_orders']; ?>
                        </td>

                        <td class="rejected">
                            <?php echo $row['rejected_orders']; ?>
                        </td>

                        <td class="pending">
                            <?php echo $row['pending_orders']; ?>
                        </td>

                        <td><?php echo $row['supplied_quantity']; ?></td>

                        <td>
                            Rs. <?php echo number_format($row['approved_purchase_value'], 2); ?>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty">
                        No approved suppliers found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div style="text-align:center;">
        <a href="admin_dashbord.php" class="back-btn">
            Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
