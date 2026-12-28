<?php
session_start();
include "config/db.php";

// Check Admin Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Approve or Reject Users
if (isset($_POST['update_status'])) {

    $user_id = (int) $_POST['user_id'];
    $new_status = $_POST['new_status'];

    if (in_array($new_status, ['approved', 'rejected'], true)) {

        $sql = "UPDATE users SET status = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "si", $new_status, $user_id);
        mysqli_stmt_execute($stmt);

        header("Location: manage_users.php");
        exit();
    }
}

// Get Pending Users
$sql = "SELECT * FROM users WHERE status = 'pending' ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | FreshBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            padding: 35px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #c2185b;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
            overflow-x: auto;
        }

        .card h2 {
            color: #c2185b;
            margin-bottom: 20px;
            font-size: 23px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 14px 12px;
            text-align: left;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #f3dce5;
            color: #444;
        }

        tr:hover {
            background: #fff5f8;
        }

        .status {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        button {
            border: none;
            padding: 9px 13px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            color: white;
        }

        .approve {
            background: #28a745;
        }

        .approve:hover {
            background: #218838;
        }

        .reject {
            background: #dc3545;
        }

        .reject:hover {
            background: #c82333;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #777;
            background: #fff5f8;
            border-radius: 10px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #fce4ec;
            color: #c2185b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #f8bbd0;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .card {
                padding: 15px;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1> FreshBloom</h1>
        <p>User Account Management</p>
    </div>

    <div class="card">

        <h2>Manage Pending Users</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>

            <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['user_id']; ?></td>

                <td><?php echo htmlspecialchars($row['full_name']); ?></td>

                <td><?php echo htmlspecialchars($row['email']); ?></td>

                <td><?php echo ucfirst(htmlspecialchars($row['role'])); ?></td>

                <td>
                    <span class="status">
                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                    </span>
                </td>

                <td>
                    <div class="actions">

                        <form method="POST" action="">
                            <input type="hidden" name="user_id"
                                   value="<?php echo $row['user_id']; ?>">

                            <input type="hidden" name="new_status"
                                   value="approved">

                            <button type="submit" name="update_status"
                                    class="approve">
                                Approve
                            </button>
                        </form>

                        <form method="POST" action="">
                            <input type="hidden" name="user_id"
                                   value="<?php echo $row['user_id']; ?>">

                            <input type="hidden" name="new_status"
                                   value="rejected">

                            <button type="submit" name="update_status"
                                    class="reject">
                                Reject
                            </button>
                        </form>

                    </div>
                </td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <div class="empty-message">
                No pending users available.
            </div>

        <?php } ?>

    </div>

    <a href="admin_dashbord.php" class="back-btn">
        ← Back to Admin Dashboard
    </a>

</div>

</body>
</html>
