<?php
session_start();
include "config/db.php";

// Check shop owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

$message = "";

// Get product ID
if (!isset($_GET['id'])) {
    die("Product ID not found.");
}

$product_id = (int) $_GET['id'];

// Get product details
$sql = "SELECT products.*, users.full_name AS supplier_name
        FROM products
        JOIN users ON products.supplier_id = users.user_id
        WHERE products.product_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}

// Place order
if (isset($_POST['place_order'])) {

    $quantity = (int) $_POST['quantity'];

    if ($quantity <= 0) {
        $message = "Please enter a valid quantity.";
    } elseif ($quantity > $product['quantity']) {
        $message = "Not enough stock available.";
    } else {

        $shop_owner_id = $_SESSION['user_id'];
        $supplier_id = $product['supplier_id'];
        $total_price = $product['price'] * $quantity;

        // Start database transaction
        mysqli_begin_transaction($conn);

        // Reduce available stock
        $sql = "UPDATE products
                SET quantity = quantity - ?
                WHERE product_id = ?
                AND quantity >= ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iii",
            $quantity,
            $product_id,
            $quantity
        );

        if (mysqli_stmt_execute($stmt) &&
            mysqli_stmt_affected_rows($stmt) == 1) {

            // Insert order details
            $sql = "INSERT INTO orders
                    (shop_owner_id, supplier_id, product_id, quantity, total_price)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iiiid",
                $shop_owner_id,
                $supplier_id,
                $product_id,
                $quantity,
                $total_price
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_commit($conn);
                $message = "Order placed successfully!";

                // Update displayed quantity
                $product['quantity'] -= $quantity;

            } else {
                mysqli_rollback($conn);
                $message = "Error placing order.";
            }

        } else {
            mysqli_rollback($conn);
            $message = "Not enough stock available.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Place Order - FreshBloom</title>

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
            color: #333;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 550px;
            margin: auto;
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

        .product-details {
            background: #fff5f8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            line-height: 2;
        }

        .product-details p {
            border-bottom: 1px solid #f3dce5;
            padding: 5px 0;
        }

        .product-details p:last-child {
            border-bottom: none;
        }

        .product-details strong {
            color: #b52b70;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #d63384;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #d63384;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #a61e62;
        }

        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .message {
            text-align: center;
            color: #b52b70;
            background: #fff0f6;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            color: #a61e62;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">Place Your Flower Order</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="product-details">

        <p>
            <strong>Flower:</strong>
            <?php echo htmlspecialchars($product['flower_name']); ?>
        </p>

        <p>
            <strong>Supplier:</strong>
            <?php echo htmlspecialchars($product['supplier_name']); ?>
        </p>

        <p>
            <strong>Price:</strong>
            Rs. <?php echo number_format($product['price'], 2); ?>
        </p>

        <p>
            <strong>Available Quantity:</strong>
            <?php echo $product['quantity']; ?>
        </p>

    </div>

    <?php if ($product['quantity'] > 0) { ?>

        <form method="POST">

            <label>Order Quantity:</label>

            <input
                type="number"
                name="quantity"
                min="1"
                max="<?php echo $product['quantity']; ?>"
                required
            >

            <button type="submit" name="place_order">
                Place Order
            </button>

        </form>

    <?php } else { ?>

        <p class="message">This product is currently out of stock.</p>

    <?php } ?>

    <a href="shop_owner_products.php" class="back-link">
        ← Back to Available Products
    </a>

</div>

</body>
</html>