
<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {

    $product_id = (int) $_GET['id'];

    // Delete only the logged-in shop owner's product
    $sql = "DELETE FROM shop_owner_products
            WHERE product_id = ? AND shop_owner_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $product_id, $shop_owner_id);

   if (mysqli_stmt_execute($stmt)) {
    header("Location: view_shop_products.php");
    exit();
} else {
    if (mysqli_errno($conn) == 1451) {
        echo "Cannot delete this product because customer orders are linked to it.";
        echo "<br><a href='view_shop_products.php'>Back to My Products</a>";
    } else {
        echo "Delete Error: " . mysqli_error($conn);
    }
}

} else {
    header("Location: view_shop_products.php");
    exit();
}
?>
