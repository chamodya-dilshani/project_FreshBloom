<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$message = "";

if (!isset($_GET['id'])) {
    die("Product not selected!");
}

$product_id = (int) $_GET['id'];

$sql = "SELECT * FROM shop_owner_products WHERE product_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

if (isset($_POST['place_order'])) {

    $customer_id = $_SESSION['user_id'];
    $quantity = (int) $_POST['quantity'];

    if ($quantity <= 0) {
        $message = "Please enter a valid quantity.";

    } elseif ($quantity > $product['quantity']) {
        $message = "Not enough stock available!";

    } else {

        $total_price = $product['price'] * $quantity;

        mysqli_begin_transaction($conn);

        $sql = "UPDATE shop_owner_products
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

        $success = mysqli_stmt_execute($stmt);

        if ($success && mysqli_stmt_affected_rows($stmt) === 1) {

            $sql = "INSERT INTO customer_orders
                    (customer_id, shop_owner_id, product_id,
                     quantity, total_price)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iiiid",
                $customer_id,
                $product['shop_owner_id'],
                $product_id,
                $quantity,
                $total_price
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_commit($conn);

                header("Location: /FreshBloom/customer_product.php");
                exit();

            } else {
                mysqli_rollback($conn);
                $message = "Error placing order!";
            }

        } else {
            mysqli_rollback($conn);
            $message = "Stock is no longer available in that quantity!";
        }
    }

    // Refresh stock details after an unsuccessful order attempt
    $sql = "SELECT * FROM shop_owner_products WHERE product_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        die("Product not found!");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Place Order | FreshBloom</title>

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
            max-width: 550px;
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

        .order-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
        }

        .order-title {
            text-align: center;
            color: #c2185b;
            margin-bottom: 25px;
        }

        .product-details {
            background: #fff5f8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .product-details h3 {
            color: #c2185b;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f3dce5;
            color: #555;
        }

        .detail:last-child {
            border-bottom: none;
        }

        .detail strong {
            color: #333;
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

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5c8d4;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.2);
        }

        .message {
            background: #fce4ec;
            color: #ad1457;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }

        .order-btn {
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

        .order-btn:hover {
            background: #c2185b;
        }

        .order-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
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
            .order-card {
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
        <h1>FreshBloom</h1>
        <p>Order Your Favourite Flowers</p>
    </div>

    <div class="order-card">

        <h2 class="order-title">Place Your Order</h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <div class="product-details">

            <h3>
                <?php echo htmlspecialchars($product['flower_name']); ?>
            </h3>

            <div class="detail">
                <span>Price per Flower</span>
                <strong>Rs. <?php echo number_format((float)$product['price'], 2); ?></strong>
            </div>

            <div class="detail">
                <span>Available Quantity</span>
                <strong><?php echo $product['quantity']; ?></strong>
            </div>

        </div>

        <form method="POST">

            <div class="form-group">
                <label>Enter Quantity</label>

                <input type="number"
                       name="quantity"
                       min="1"
                       max="<?php echo $product['quantity']; ?>"
                       placeholder="Enter required quantity"
                       required
                       <?php echo ($product['quantity'] <= 0) ? 'disabled' : ''; ?>>
            </div>

            <button type="submit"
                    name="place_order"
                    class="order-btn"
                    <?php echo ($product['quantity'] <= 0) ? 'disabled' : ''; ?>>

                <?php echo ($product['quantity'] <= 0) ? 'Out of Stock' : 'Place Order'; ?>

            </button>

        </form>

        <a href="customer_product.php" class="back-link">
            ← Back to Products
        </a>

    </div>

</div>

</body>
</html>
