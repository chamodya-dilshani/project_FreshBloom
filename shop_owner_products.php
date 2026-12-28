<?php
session_start();
include "config/db.php";

// Check shop owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

// Search supplier or flower
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT products.*, users.full_name AS supplier_name
        FROM products
        JOIN users ON products.supplier_id = users.user_id
        WHERE users.full_name LIKE ? OR products.flower_name LIKE ?";

$stmt = mysqli_prepare($conn, $sql);

$search_value = "%" . $search . "%";

mysqli_stmt_bind_param($stmt, "ss", $search_value, $search_value);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Flowers - FreshBloom</title>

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
            margin-bottom: 25px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        .search-form input:focus {
            outline: none;
            border-color: #d63384;
        }

        .search-form button {
            padding: 12px 22px;
            background: #d63384;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-form button:hover {
            background: #a61e62;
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

        .order-btn {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .order-btn:hover {
            background: #a61e62;
        }

        .disabled-btn {
            display: inline-block;
            background: #ccc;
            color: #555;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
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

            .search-form {
                flex-direction: column;
            }

            .search-form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">Available Flower Products from Suppliers</p>

    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search supplier or flower name"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Flower Name</th>
                <th>Supplier</th>
                <th>Description</th>
                <th>Price</th>
                <th>Available Quantity</th>
                <th>Stock Status</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['supplier_name']); ?>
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
                            <?php if ($row['quantity'] > 0) { ?>

                                <a class="order-btn"
                                   href="place_order.php?id=<?php echo $row['product_id']; ?>">
                                    Order Now
                                </a>

                            <?php } else { ?>

                                <span class="disabled-btn">
                                    Out of Stock
                                </span>

                            <?php } ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty-message">
                        No flower products found.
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