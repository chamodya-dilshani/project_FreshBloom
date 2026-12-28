
<?php
session_start();
include "config/db.php";

// Check Supplier Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'supplier') {
    header("Location: login.php");
    exit();
}

$supplier_id = $_SESSION['user_id'];
$message = "";

// Check Product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_products.php");
    exit();
}

$product_id = (int) $_GET['id'];

// Get Product Details
$product_sql = "SELECT * FROM products
                WHERE product_id = ? AND supplier_id = ?";

$product_stmt = mysqli_prepare($conn, $product_sql);
mysqli_stmt_bind_param($product_stmt, "ii", $product_id, $supplier_id);
mysqli_stmt_execute($product_stmt);

$product_result = mysqli_stmt_get_result($product_stmt);

if (!$product_result || mysqli_num_rows($product_result) == 0) {
    die("Product not found or you do not have permission to edit this product.");
}

$product = mysqli_fetch_assoc($product_result);

// Update Product
if (isset($_POST['update_product'])) {

    $category_id = (int) $_POST['category_id'];
    $flower_name = trim($_POST['flower_name']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $quantity = (int) $_POST['quantity'];

    if (
        $category_id <= 0 ||
        $flower_name === "" ||
        $price < 0 ||
        $quantity < 0
    ) {
        $message = "Please enter valid product details.";
    } else {

        $update_sql = "UPDATE products
                       SET category_id = ?,
                           flower_name = ?,
                           description = ?,
                           price = ?,
                           quantity = ?
                       WHERE product_id = ? AND supplier_id = ?";

        $update_stmt = mysqli_prepare($conn, $update_sql);

        mysqli_stmt_bind_param(
            $update_stmt,
            "issdiii",
            $category_id,
            $flower_name,
            $description,
            $price,
            $quantity,
            $product_id,
            $supplier_id
        );

        if (mysqli_stmt_execute($update_stmt)) {
            header("Location: view_products.php");
            exit();
        } else {
            $message = "Product update failed. Please try again.";
        }
    }

    // Keep entered values if validation or update fails
    $product['category_id'] = $category_id;
    $product['flower_name'] = $flower_name;
    $product['description'] = $description;
    $product['price'] = $price;
    $product['quantity'] = $quantity;
}

// Get Categories
$category_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$category_result = mysqli_query($conn, $category_sql);

if (!$category_result) {
    die("Category query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Flower Product - FreshBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #333;
            min-height: 100vh;
        }

        header {
            background: #b52b70;
            color: white;
            padding: 20px 6%;
            text-align: center;
        }

        header h1 {
            font-size: 28px;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #b52b70;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #b52b70;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: #b52b70;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #92205a;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #b52b70;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .message {
            color: #d00000;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1> FreshBloom</h1>
</header>

<div class="container">

    <h2>Edit Flower Product</h2>

    <?php if (!empty($message)) { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Flower Category:</label>

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php while ($category = mysqli_fetch_assoc($category_result)) { ?>

                <option
                    value="<?php echo $category['category_id']; ?>"
                    <?php
                    echo (
                        $category['category_id'] == $product['category_id']
                    ) ? 'selected' : '';
                    ?>
                >
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>

            <?php } ?>

        </select>

        <label>Flower Name:</label>

        <input
            type="text"
            name="flower_name"
            value="<?php echo htmlspecialchars($product['flower_name']); ?>"
            required
        >

        <label>Description:</label>

        <textarea name="description"><?php
            echo htmlspecialchars($product['description'] ?? '');
        ?></textarea>

        <label>Price (Rs.):</label>

        <input
            type="number"
            name="price"
            min="0"
            step="0.01"
            value="<?php echo htmlspecialchars($product['price']); ?>"
            required
        >

        <label>Quantity:</label>

        <input
            type="number"
            name="quantity"
            min="0"
            value="<?php echo htmlspecialchars($product['quantity']); ?>"
            required
        >

        <button type="submit" name="update_product" class="btn">
            Update Product
        </button>

    </form>

    <a href="view_products.php" class="back-link">
        ← Back to My Products
    </a>

</div>

</body>
</html>
