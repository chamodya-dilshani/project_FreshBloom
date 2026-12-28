
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT shop_owner_products.*,
        users.full_name AS shop_owner_name,
        categories.category_name
        FROM shop_owner_products
        JOIN users ON shop_owner_products.shop_owner_id = users.user_id
        LEFT JOIN categories
        ON shop_owner_products.category_id = categories.category_id
        ORDER BY shop_owner_products.product_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Flowers | FreshBloom</title>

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

        .category {
            background: #fce4ec;
            color: #c2185b;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 13px;
        }

        .order-btn {
            display: inline-block;
            padding: 9px 15px;
            background: #e91e63;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .order-btn:hover {
            background: #c2185b;
        }

        .out-stock {
            color: #d32f2f;
            font-weight: bold;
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
        <p>Discover Beautiful Flowers From Our Shops</p>
    </div>

    <div class="table-card">

        <h2 class="table-title">Available Flower Products</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>

            <tr>
                <th>Flower Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Price (Rs.)</th>
                <th>Quantity</th>
                <th>Shop Owner</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['flower_name']); ?>
                </td>

                <td>
                    <span class="category">
                        <?php echo htmlspecialchars($row['category_name'] ?? 'Not Assigned'); ?>
                    </span>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                </td>

                <td>
                    <?php echo number_format((float)$row['price'], 2); ?>
                </td>

                <td>
                    <?php echo $row['quantity']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['shop_owner_name']); ?>
                </td>

                <td>
                    <?php if ($row['quantity'] > 0) { ?>

                        <a class="order-btn"
                           href="place_customer_order.php?id=<?php echo $row['product_id']; ?>">
                            Order Now
                        </a>

                    <?php } else { ?>

                        <span class="out-stock">Out of Stock</span>

                    <?php } ?>
                </td>

            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                No flower products are currently available.
            </div>

        <?php } ?>

    </div>

    <a href="customer.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
