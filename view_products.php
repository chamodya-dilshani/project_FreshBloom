<?php
session_start();
include "config/db.php";

// Check supplier login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'supplier') {
    header("Location: login.php");
    exit();
}

$supplier_id = $_SESSION['user_id'];

// Get products added by this supplier
$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.category_id
        WHERE products.supplier_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $supplier_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Products - FreshBloom</title>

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
            min-width: 900px;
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

        .low-stock {
            color: #d62828;
            background: #ffe5e5;
            padding: 7px 10px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .available {
            color: #218838;
            background: #e2f5e8;
            padding: 7px 10px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            margin: 3px;
        }

        .edit-btn {
            background: #3498db;
        }

        .edit-btn:hover {
            background: #217dbb;
        }

        .delete-btn {
            background: #e74c3c;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #777;
            font-size: 16px;
        }

        .buttons {
            text-align: center;
            margin-top: 30px;
        }

        .add-btn {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 12px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px;
        }

        .add-btn:hover {
            background: #a61e62;
        }

        .back-link {
            display: inline-block;
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
            margin: 15px;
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

    <p class="subtitle">My Flower Products</p>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Product ID</th>
                <th>Flower Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Stock Alert</th>
                <th>Action</th>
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

                    <td>
                        <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                    </td>

                    <td>
                        Rs. <?php echo number_format($row['price'], 2); ?>
                    </td>

                    <td>
                        <?php echo $row['quantity']; ?>
                    </td>

                    <td>
                        <?php if ($row['quantity'] <= 5) { ?>

                            <span class="low-stock">
                                Low Stock Alert!
                            </span>

                        <?php } else { ?>

                            <span class="available">
                                Stock Available
                            </span>

                        <?php } ?>
                    </td>

                    <td>

                        <a class="edit-btn"
                           href="edit_product.php?id=<?php echo $row['product_id']; ?>">
                            Edit
                        </a>

                        <a class="delete-btn"
                           href="delete_product.php?id=<?php echo $row['product_id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this product?');">
                            Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty-message">
                        No products added yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div class="buttons">

        <a href="add_product.php" class="add-btn">
            + Add New Product
        </a>

        <br>

        <a href="supplier.php" class="back-link">
            ← Back to Supplier Dashboard
        </a>

    </div>

</div>

</body>
</html>
