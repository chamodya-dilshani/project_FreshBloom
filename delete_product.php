<?php
session_start();
include "config/db.php";

// Check supplier login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'supplier') {
    header("Location: login.php");
    exit();
}

$supplier_id = $_SESSION['user_id'];

// Get product ID
if (!isset($_GET['id'])) {
    die("Product ID not found.");
}

$product_id = (int) $_GET['id'];

// Delete only supplier's own product
$sql = "DELETE FROM products WHERE product_id = ? AND supplier_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $supplier_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view_products.php");
    exit();
} else {
    echo "Error deleting product.";
}
?>