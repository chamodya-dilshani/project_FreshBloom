 
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit();
}

$message = "";

// Get all categories
$category_sql = "SELECT * FROM categories ORDER BY category_name ASC";
$category_result = mysqli_query($conn, $category_sql);

// Add product
if (isset($_POST['add_product'])) {

    $supplier_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'];
    $flower_name = trim($_POST['flower_name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO products
            (supplier_id, category_id, flower_name, description, price, quantity)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iissdi",
        $supplier_id,
        $category_id,
        $flower_name,
        $description,
        $price,
        $quantity
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error adding product.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Flower Product - FreshBloom</title>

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

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #d63384;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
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

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
            }
        }
        .logo img {
             width: 100px;
             height: auto;
            display: block;
        }
    </style>
</head>

<body>

<div class="container">

     <div class="container">
     <h1> FreshBloom</h1>  
    </div>
    

    <p class="subtitle">Add a New Flower Product</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Flower Category:</label>

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php while ($category = mysqli_fetch_assoc($category_result)) { ?>

                <option value="<?php echo $category['category_id']; ?>">
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>

            <?php } ?>

        </select>

        <label>Flower Name:</label>
        <input type="text" name="flower_name" required>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <label>Price (Rs.):</label>
        <input type="number" name="price" step="0.01" min="0.01" required>

        <label>Quantity:</label>
        <input type="number" name="quantity" min="0" required>

        <button type="submit" name="add_product">
            Add Product
        </button>

    </form>

    <a href="supplier.php" class="back-link">
        ← Back to Supplier Dashboard
    </a>

</div>

</body>
</html>
