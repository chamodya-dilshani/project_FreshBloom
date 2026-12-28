
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: view_shop_products.php");
    exit();
}

$product_id = (int) $_GET['id'];
$message = "";

if (isset($_POST['update_product'])) {

    $flower_name = trim($_POST['flower_name']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    $sql = "UPDATE shop_owner_products
            SET flower_name = ?, category_id = ?, description = ?, price = ?, quantity = ?
            WHERE product_id = ? AND shop_owner_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sisdiii",
        $flower_name, $category_id, $description,
        $price, $quantity, $product_id, $shop_owner_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_shop_products.php");
        exit();
    } else {
        $message = "Product update failed!";
    }
}

$sql = "SELECT * FROM shop_owner_products
        WHERE product_id = ? AND shop_owner_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $shop_owner_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

$category_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$category_result = mysqli_query($conn, $category_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Shop Product | FreshBloom</title>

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
            padding: 40px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #c2185b;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
        }

        .form-title {
            text-align: center;
            color: #c2185b;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #444;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5c8d4;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.2);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .message {
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            background: #fce4ec;
            color: #ad1457;
            border-radius: 8px;
        }

        .update-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: #e91e63;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .update-btn:hover {
            background: #c2185b;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #c2185b;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 22px;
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
        <h1>🌸 FreshBloom</h1>
        <p>Manage Your Flower Products</p>
    </div>

    <div class="form-card">

        <h2 class="form-title">Edit Shop Product</h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Flower Name</label>
                <input type="text" name="flower_name"
                       value="<?php echo htmlspecialchars($product['flower_name']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Flower Category</label>

                <select name="category_id">
                    <option value="">Select Category</option>

                    <?php while ($category = mysqli_fetch_assoc($category_result)) { ?>

                        <option value="<?php echo $category['category_id']; ?>"
                            <?php if ($product['category_id'] == $category['category_id']) echo "selected"; ?>>

                            <?php echo htmlspecialchars($category['category_name']); ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Price (Rs.)</label>
                <input type="number" step="0.01" min="0.01"
                       name="price"
                       value="<?php echo $product['price']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" min="0"
                       name="quantity"
                       value="<?php echo $product['quantity']; ?>"
                       required>
            </div>

            <button type="submit" name="update_product" class="update-btn">
                Update Product
            </button>

        </form>

        <a href="view_shop_products.php" class="back-link">
            ← Back to My Products
        </a>

    </div>

</div>

</body>
</html>
