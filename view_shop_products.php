
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

$sql = "SELECT shop_owner_products.*, categories.category_name
        FROM shop_owner_products
        LEFT JOIN categories
        ON shop_owner_products.category_id = categories.category_id
        WHERE shop_owner_products.shop_owner_id = ?
        ORDER BY shop_owner_products.product_id DESC";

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

    <title>My Shop Products | FreshBloom</title>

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
            margin-bottom: 20px;
            font-size: 22px;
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
            padding: 13px 10px;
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

        .edit-btn, .delete-btn {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            margin: 2px;
        }

        .edit-btn {
            background: #2196a6;
        }

        .edit-btn:hover {
            background: #147987;
        }

        .delete-btn {
            background: #e53935;
        }

        .delete-btn:hover {
            background: #b71c1c;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        .add-btn, .back-btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px;
        }

        .add-btn {
            background: #e91e63;
            color: white;
        }

        .add-btn:hover {
            background: #c2185b;
        }

        .back-btn {
            background: #fce4ec;
            color: #c2185b;
        }

        .back-btn:hover {
            background: #f8bbd0;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #888;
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
        <p>Manage Your Flower Products</p>
    </div>

    <div class="table-card">

        <h2 class="table-title">My Shop Products</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>
            <tr>
                <th>Product ID</th>
                <th>Flower Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Price (Rs.)</th>
                <th>Quantity</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['product_id']; ?></td>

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
                    <a class="edit-btn"
                       href="edit_shop_product.php?id=<?php echo $row['product_id']; ?>">
                        Edit
                    </a>

                    <a class="delete-btn"
                       href="delete_shop_product.php?id=<?php echo $row['product_id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this product?');">
                        Delete
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                No products available. Please add your first flower product.
            </div>

        <?php } ?>

    </div>

    <div class="buttons">

        <a href="add_shop_product.php" class="add-btn">
            + Add New Product
        </a>

        <a href="shop_owner_dashbord.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
