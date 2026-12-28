
<?php
session_start();
include "config/db.php";

// Check supplier login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'supplier') {
    header("Location: login.php");
    exit();
}

$supplier_id = $_SESSION['user_id'];
$message = "";

// Update order status
if (isset($_POST['update_status'])) {

    $order_id = (int) $_POST['order_id'];
    $new_status = $_POST['new_status'];

    if (in_array($new_status, ['approved', 'rejected'])) {

        mysqli_begin_transaction($conn);

        $sql = "SELECT product_id, quantity
                FROM orders
                WHERE order_id = ?
                AND supplier_id = ?
                AND status = 'pending'
                FOR UPDATE";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_rollback($conn);
            die("SQL Error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "ii", $order_id, $supplier_id);
        mysqli_stmt_execute($stmt);

        $result_order = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($result_order);

        if (!$order) {

            mysqli_rollback($conn);
            $message = "Order not found or already updated!";

        } else {

            $success = true;

            if ($new_status == 'rejected') {

                $sql = "UPDATE products
                        SET quantity = quantity + ?
                        WHERE product_id = ?";

                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    mysqli_rollback($conn);
                    die("SQL Error: " . mysqli_error($conn));
                }

                mysqli_stmt_bind_param(
                    $stmt,
                    "ii",
                    $order['quantity'],
                    $order['product_id']
                );

                $success = mysqli_stmt_execute($stmt);
            }

            if ($success) {

                $sql = "UPDATE orders
                        SET status = ?
                        WHERE order_id = ?
                        AND supplier_id = ?
                        AND status = 'pending'";

                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    mysqli_rollback($conn);
                    die("SQL Error: " . mysqli_error($conn));
                }

                mysqli_stmt_bind_param(
                    $stmt,
                    "sii",
                    $new_status,
                    $order_id,
                    $supplier_id
                );

                $success = mysqli_stmt_execute($stmt);
            }

            if ($success) {
                mysqli_commit($conn);
                $message = "Order status updated successfully!";
            } else {
                mysqli_rollback($conn);
                $message = "Error updating order status.";
            }
        }
    }
}

// Get orders received by this supplier
$sql = "SELECT orders.*, products.flower_name,
        users.full_name AS shop_owner_name
        FROM orders
        JOIN products ON orders.product_id = products.product_id
        JOIN users ON orders.shop_owner_id = users.user_id
        WHERE orders.supplier_id = ?
        ORDER BY orders.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $supplier_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Supplier Orders - FreshBloom</title>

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

        .message {
            text-align: center;
            background: #fff0f6;
            color: #b52b70;
            padding: 13px;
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
            min-width: 900px;
        }

        th {
            background: #d63384;
            color: white;
            padding: 14px 10px;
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
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .action-form {
            display: flex;
            justify-content: center;
            gap: 7px;
        }

        button {
            padding: 8px 13px;
            border: none;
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
            background: #dc3545;
        }

        .reject-btn:hover {
            background: #c82333;
        }

        .empty-message {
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

    <h1>🌸 FreshBloom</h1>
    <p class="subtitle">Orders Received</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Order ID</th>
                <th>Shop Owner</th>
                <th>Flower Name</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
                <th>Order Date</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['order_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['shop_owner_name']); ?>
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

                        <?php if ($row['status'] == 'pending') { ?>

                            <form method="POST" class="action-form">

                                <input type="hidden"
                                       name="order_id"
                                       value="<?php echo $row['order_id']; ?>">

                                <button type="submit"
                                        name="update_status"
                                        value="1"
                                        class="approve-btn"
                                        onclick="this.form.new_status.value='approved'">
                                    Approve
                                </button>

                                <button type="submit"
                                        name="update_status"
                                        value="1"
                                        class="reject-btn"
                                        onclick="this.form.new_status.value='rejected'">
                                    Reject
                                </button>

                                <input type="hidden" name="new_status" value="">

                            </form>

                        <?php } else { ?>

                            <span>Completed</span>

                        <?php } ?>

                    </td>

                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty-message">
                        No orders received yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="supplier.php" class="back-link">
        ← Back to Supplier Dashboard
    </a>

</div>

</body>
</html>