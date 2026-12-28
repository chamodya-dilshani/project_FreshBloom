<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];
$message = "";

// Record flower wastage
if (isset($_POST['add_wastage'])) {

    $product_id = (int)$_POST['product_id'];
    $quantity_wasted = (int)$_POST['quantity_wasted'];
    $wastage_reason = trim($_POST['wastage_reason']);
    $wastage_date = $_POST['wastage_date'];

    mysqli_begin_transaction($conn);

    // Get product details and lock stock row
    $sql = "SELECT flower_name, price, quantity
            FROM shop_owner_products
            WHERE product_id = ? AND shop_owner_id = ?
            FOR UPDATE";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $product_id, $shop_owner_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {

        mysqli_rollback($conn);
        $message = "Invalid product selected!";

    } elseif ($quantity_wasted <= 0) {

        mysqli_rollback($conn);
        $message = "Please enter a valid quantity!";

    } elseif (empty($wastage_reason)) {

        mysqli_rollback($conn);
        $message = "Please enter the wastage reason!";

    } elseif ($quantity_wasted > $product['quantity']) {

        mysqli_rollback($conn);
        $message = "Not enough stock available for wastage!";

    } else {

        $flower_name = $product['flower_name'];
        $cost_per_flower = $product['price'];
        $total_loss = $quantity_wasted * $cost_per_flower;

        // Reduce stock quantity
        $update = "UPDATE shop_owner_products
                   SET quantity = quantity - ?
                   WHERE product_id = ?
                   AND shop_owner_id = ?
                   AND quantity >= ?";

        $stmt = mysqli_prepare($conn, $update);

        mysqli_stmt_bind_param(
            $stmt,
            "iiii",
            $quantity_wasted,
            $product_id,
            $shop_owner_id,
            $quantity_wasted
        );

        if (mysqli_stmt_execute($stmt) &&
            mysqli_stmt_affected_rows($stmt) === 1) {

            // Insert wastage record
            $insert = "INSERT INTO flower_wastage
                       (shop_owner_id, product_id, flower_name,
                        quantity_wasted, wastage_reason,
                        cost_per_flower, total_loss, wastage_date)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $insert);

            mysqli_stmt_bind_param(
                $stmt,
                "iisisdds",
                $shop_owner_id,
                $product_id,
                $flower_name,
                $quantity_wasted,
                $wastage_reason,
                $cost_per_flower,
                $total_loss,
                $wastage_date
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_commit($conn);
                $message = "Flower wastage recorded successfully! Stock updated.";

            } else {

                mysqli_rollback($conn);
                $message = "Wastage recording failed!";
            }

        } else {

            mysqli_rollback($conn);
            $message = "Stock is no longer available!";
        }
    }
}

// Get Shop Owner products
$sql = "SELECT product_id, flower_name, price, quantity
        FROM shop_owner_products
        WHERE shop_owner_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $shop_owner_id);
mysqli_stmt_execute($stmt);

$products = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Record Flower Wastage - FreshBloom</title>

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

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        input:focus, select:focus {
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

    <h1>🌸 FreshBloom</h1>

    <p class="subtitle">Record Flower Wastage</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Select Flower:</label>

        <select name="product_id" required>
            <option value="">Select Product</option>

            <?php while ($row = mysqli_fetch_assoc($products)) { ?>

                <option value="<?php echo $row['product_id']; ?>">
                    <?php echo htmlspecialchars($row['flower_name']); ?>
                    - Rs. <?php echo number_format($row['price'], 2); ?>
                    (Stock: <?php echo $row['quantity']; ?>)
                </option>

            <?php } ?>

        </select>

        <label>Quantity Wasted:</label>

        <input type="number" name="quantity_wasted" min="1" required>

        <label>Wastage Reason:</label>

        <input
            type="text"
            name="wastage_reason"
            placeholder="Example: Damaged or wilted flowers"
            required
        >

        <label>Wastage Date:</label>

        <input
            type="date"
            name="wastage_date"
            value="<?php echo date('Y-m-d'); ?>"
            max="<?php echo date('Y-m-d'); ?>"
            required
        >

        <button type="submit" name="add_wastage">
            Record Wastage
        </button>

    </form>

    <a href="shop_owner_dashbord.php" class="back-link">
        ← Back to Shop Owner Dashboard
    </a>

</div>

</body>
</html>