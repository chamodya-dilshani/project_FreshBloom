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

// Update Event Status
if (isset($_POST['update_status'])) {

    $event_id = (int)$_POST['event_id'];
    $status = $_POST['status'];

    if (in_array($status, ['planned', 'completed', 'cancelled'])) {

        $sql = "UPDATE event_orders
                SET status = ?
                WHERE event_id = ? AND shop_owner_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sii",
                $status,
                $event_id,
                $shop_owner_id
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Event status updated successfully!";
            } else {
                $message = "Status update failed!";
            }

            mysqli_stmt_close($stmt);

        } else {
            $message = "Database query error!";
        }

    } else {
        $message = "Invalid status!";
    }
}

// Get Shop Owner's events
$sql = "SELECT * FROM event_orders
        WHERE shop_owner_id = ?
        ORDER BY event_date ASC";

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

    <title>My Event Plans - FreshBloom</title>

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

        .message {
            text-align: center;
            background: #fff0f6;
            color: #b52b70;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #d63384;
            color: white;
            padding: 14px 10px;
            text-align: left;
        }

        td {
            padding: 13px 10px;
            border-bottom: 1px solid #f0dce6;
            vertical-align: middle;
        }

        tr:hover {
            background: #fff8fb;
        }

        select {
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 7px;
            width: 100%;
        }

        button {
            padding: 9px 16px;
            background: #d63384;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #a61e62;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .planned {
            background: #fff0c2;
            color: #946200;
        }

        .completed {
            background: #d8f5df;
            color: #217a37;
        }

        .cancelled {
            background: #ffe0e0;
            color: #b52b2b;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .links {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .links a {
            text-decoration: none;
            color: white;
            background: #d63384;
            padding: 11px 22px;
            border-radius: 25px;
            font-weight: bold;
        }

        .links a:hover {
            background: #a61e62;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .container {
                padding: 20px 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FreshBloom</h1>

    <p class="subtitle">My Event-Based Bulk Order Plans</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="table-wrapper">

        <table>

            <tr>
                <th>Event ID</th>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Flower Requirements</th>
                <th>Estimated Quantity</th>
                <th>Notes</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['event_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['event_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['event_date']); ?>
                        </td>

                        <td>
                            <?php echo nl2br(htmlspecialchars($row['flower_requirements'])); ?>
                        </td>

                        <td>
                            <?php echo $row['estimated_quantity']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['notes'] ?? ''); ?>
                        </td>

                        <td>
                            <span class="status <?php echo htmlspecialchars($row['status']); ?>">
                                <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                            </span>
                        </td>

                        <td>

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="event_id"
                                    value="<?php echo $row['event_id']; ?>"
                                >

                                <select name="status" required>

                                    <option value="planned"
                                        <?php if ($row['status'] == 'planned') echo 'selected'; ?>>
                                        Planned
                                    </option>

                                    <option value="completed"
                                        <?php if ($row['status'] == 'completed') echo 'selected'; ?>>
                                        Completed
                                    </option>

                                    <option value="cancelled"
                                        <?php if ($row['status'] == 'cancelled') echo 'selected'; ?>>
                                        Cancelled
                                    </option>

                                </select>

                                <button type="submit" name="update_status">
                                    Update
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty">
                        No event plans found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div class="links">
        <a href="add_event.php">+ Add New Event</a>
        <a href="shop_owner_dashbord.php">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
