
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'shop_owner') {
    header("Location: login.php");
    exit();
}

$message = "";

$category_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$category_result = mysqli_query($conn, $category_sql);

if (isset($_POST['add_product'])) {

    $shop_owner_id = $_SESSION['user_id'];
    $category_id = (int) $_POST['category_id'];
    $flower_name = trim($_POST['flower_name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO shop_owner_products
            (shop_owner_id, category_id, flower_name, description, price, quantity)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iissdi",
        $shop_owner_id,
        $category_id,
        $flower_name,
        $description,
        $price,
        $quantity
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error adding product!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Shop Product | FreshBloom</title>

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
            background: #fff;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .message {
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            background: #fce4ec;
            color: #ad1457;
            border-radius: 8px;
        }

        .btn {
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

        .btn:hover {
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
        <p>Add a New Flower Product</p>
    </div>

    <div class="form-card">

        <h2 style="color:#c2185b; margin-bottom:25px; text-align:center;">
            Add Flower Product
        </h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Flower Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>

                    <?php while ($category = mysqli_fetch_assoc($category_result)) { ?>
                        <option value="<?php echo $category['category_id']; ?>">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Flower Name</label>
                <input type="text" name="flower_name"
                       placeholder="Enter flower name" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"
                          placeholder="Enter product description"></textarea>
            </div>

            <div class="form-group">
                <label>Price (Rs.)</label>
                <input type="number" name="price"
                       step="0.01" min="0.01"
                       placeholder="Enter price" required>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity"
                       min="0" placeholder="Enter quantity" required>
            </div>

            <button type="submit" name="add_product" class="btn">
                + Add Product
            </button>

        </form>

        <a href="shop_owner_dashbord.php" class="back-link">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
