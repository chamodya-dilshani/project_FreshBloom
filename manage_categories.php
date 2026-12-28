<?php
session_start();
include "config/db.php";

// Check Admin login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Add new category
if (isset($_POST['add_category'])) {

    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    if ($category_name == "") {
        $message = "Please enter a category name.";
    } else {

        $sql = "INSERT INTO categories (category_name, description)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $category_name,
            $description
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Category added successfully!";
        } else {
            $message = "Category already exists or could not be added.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Get all categories
$sql = "SELECT * FROM categories ORDER BY category_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Categories | FreshBloom</title>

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
            max-width: 1000px;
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
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
        }

        .card h2 {
            color: #c2185b;
            font-size: 22px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #555;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e8cbd6;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.15);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            background: #e91e63;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #c2185b;
        }

        .message {
            background: #fce4ec;
            color: #c2185b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            background: #e91e63;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f3dce5;
            color: #444;
        }

        tr:hover {
            background: #fff5f8;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #888;
        }

        .back-btn {
            display: inline-block;
            margin-top: 5px;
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
                padding: 18px;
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
        <h1>🌸 FreshBloom</h1>
        <p>Flower Category Management</p>
    </div>

    <!-- Add Category -->
    <div class="card">

        <h2>Add New Category</h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Category Name</label>
            <input
                type="text"
                name="category_name"
                placeholder="Enter category name"
                required
            >

            <label>Description</label>
            <textarea
                name="description"
                placeholder="Enter category description"
            ></textarea>

            <button type="submit" name="add_category">
                + Add Category
            </button>

        </form>

    </div>

    <!-- Available Categories -->
    <div class="card">

        <h2>Available Categories</h2>

        <div class="table-wrapper">

            <?php if (mysqli_num_rows($result) > 0) { ?>

            <table>

                <tr>
                    <th>Category ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['category_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['category_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                    </td>
                </tr>

                <?php } ?>

            </table>

            <?php } else { ?>

                <div class="empty-message">
                    No categories available.
                </div>

            <?php } ?>

        </div>

    </div>

    <a href="admin_dashbord.php" class="back-btn">
        ← Back to Admin Dashboard
    </a>

</div>

</body>
</html>
