<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];
$message = "";

// Approve or Reject Customer Order
if (isset($_POST['update_status'])) {

    $order_id = (int) $_POST['order_id'];
    $new_status = $_POST['status'];

    if (!in_array($new_status, ['approved', 'rejected'])) {
        die("Invalid order status!");
    }

    mysqli_begin_transaction($conn);

    // Get pending order belonging to this Shop Owner
    $sql = "SELECT * FROM customer_orders
            WHERE order_id = ?
            AND shop_owner_id = ?
            AND status = 'pending'
            FOR UPDATE";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $order_id, $shop_owner_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);

    if ($order) {

        // Restore stock if order is rejected
        if ($new_status === 'rejected') {

            $sql = "UPDATE shop_owner_products
                    SET quantity = quantity + ?
                    WHERE product_id = ?
                    AND shop_owner_id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $order['quantity'],
                $order['product_id'],
                $shop_owner_id
            );

            if (!mysqli_stmt_execute($stmt) ||
                mysqli_stmt_affected_rows($stmt) !== 1) {

                mysqli_rollback($conn);
                die("Stock restoration failed!");
            }
        }

        // Update order status
        $sql = "UPDATE customer_orders
                SET status = ?
                WHERE order_id = ?
                AND shop_owner_id = ?
                AND status = 'pending'";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sii",
            $new_status,
            $order_id,
            $shop_owner_id
        );

        if (mysqli_stmt_execute($stmt) &&
            mysqli_stmt_affected_rows($stmt) === 1) {

            mysqli_commit($conn);
            $message = "Order status updated successfully!";

        } else {
            mysqli_rollback($conn);
            die("Order status update failed!");
        }

    } else {
        mysqli_rollback($conn);
        $message = "Order not found or already processed!";
    }
}

// Get customer orders
$sql = "SELECT customer_orders.*,
        users.full_name AS customer_name,
        shop_owner_products.flower_name
        FROM customer_orders
        JOIN users ON customer_orders.customer_id = users.user_id
        JOIN shop_owner_products
        ON customer_orders.product_id = shop_owner_products.product_id
        WHERE customer_orders.shop_owner_id = ?
        ORDER BY customer_orders.order_id DESC";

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

    <title>Customer Orders - FreshBloom</title>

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
            max-width: 1250px;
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

        .message {
            text-align: center;
            color: #218838;
            background: #e2f5e8;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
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

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            color: #856404;
            background: #fff3cd;
        }

        .approved {
            color: #218838;
            background: #e2f5e8;
        }

        .rejected {
            color: #d62828;
            background: #ffe5e5;
        }

        .action-form {
            display: flex;
            justify-content: center;
            gap: 7px;
        }

        .approve-btn,
        .reject-btn {
            border: none;
            padding: 8px 13px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .approve-btn {
            background: #28a745;
        }

        .approve-btn:hover {
            background: #218838;
        }

        .reject-btn {
            background: #e74c3c;
        }

        .reject-btn:hover {
            background: #c0392b;
        }

        .processed {
            color: #777;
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
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">Customer Orders Management</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Flower</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['order_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['customer_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['flower_name']); ?>
                        </td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td>
                            Rs. <?php echo number_format($row['total_price'], 2); ?>
                        </td>

                        <td>
                            <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['created_at']); ?>
                        </td>

                        <td>

                            <?php if ($row['status'] === 'pending') { ?>

                                <form method="POST" class="action-form"
                                      onsubmit="return confirm('Are you sure you want to update this order?');">

                                    <input type="hidden" name="update_status" value="1">

                                    <input type="hidden" name="order_id"
                                           value="<?php echo $row['order_id']; ?>">

                                    <button type="submit" name="status"
                                            value="approved" class="approve-btn">
                                        Approve
                                    </button>

                                    <button type="submit" name="status"
                                            value="rejected" class="reject-btn">
                                        Reject
                                    </button>

                                </form>

                            <?php } else { ?>

                                <span class="processed">
                                    Already Processed
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty-message">
                        No customer orders available.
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