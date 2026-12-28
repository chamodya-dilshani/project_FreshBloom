<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

// Get stock and sales information
$sql = "SELECT
            p.product_id,
            p.flower_name,
            p.quantity,
            COALESCE(SUM(
                CASE
                    WHEN s.sale_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                    THEN s.quantity
                    ELSE 0
                END
            ), 0) AS sold_quantity
        FROM shop_owner_products p
        LEFT JOIN sales s
            ON p.product_id = s.product_id
            AND s.shop_owner_id = p.shop_owner_id
        WHERE p.shop_owner_id = ?
        GROUP BY p.product_id, p.flower_name, p.quantity
        ORDER BY sold_quantity DESC";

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

    <title>Smart Purchase Recommendations - FreshBloom</title>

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
            margin-bottom: 12px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .info-box {
            background: #fff0f6;
            border-left: 5px solid #d63384;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 25px;
            line-height: 1.6;
            color: #6e3650;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #d63384;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0dce6;
        }

        tr:hover {
            background: #fff8fb;
        }

        .recommendation {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .purchase {
            background: #ffe0e0;
            color: #b52b2b;
        }

        .low-stock {
            background: #fff0c2;
            color: #946200;
        }

        .sufficient {
            background: #d8f5df;
            color: #217a37;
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
        }
    </style>

</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">
        Smart Purchase Recommendations
    </p>

    <div class="info-box">
        <strong>About Recommendations:</strong><br>
        These recommendations are based on current flower stock
        and sales during the last 30 days.
        They help shop owners identify flowers that may need
        to be purchased again.
    </div>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Flower Name</th>
                <th>Current Stock</th>
                <th>Sold Quantity (Last 30 Days)</th>
                <th>Recommendation</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td>
                            <?php echo (int)$row['quantity']; ?>
                        </td>

                        <td>
                            <?php echo (int)$row['sold_quantity']; ?>
                        </td>

                        <td>

                            <?php
                            if ($row['quantity'] <= 10 && $row['sold_quantity'] >= 5) {
                                echo '<span class="recommendation purchase">Recommended to Purchase</span>';
                            } elseif ($row['quantity'] <= 10) {
                                echo '<span class="recommendation low-stock">Low Stock - Check Sales</span>';
                            } else {
                                echo '<span class="recommendation sufficient">Stock Sufficient</span>';
                            }
                            ?>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4" class="empty">
                        No products found.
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
