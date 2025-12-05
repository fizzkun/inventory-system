<?php
require_once 'database.php';

$error = '';
$product_id = $_GET['id'] ?? '';

if (!empty($product_id)) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        // Redirect to index after successful deletion
        header("Location: index.php?success=Product%20deleted%20successfully");
        exit();
    } else {
        $error = 'Error deleting product: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $error = 'Product ID is missing.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product - Starbox</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>☕ STARBOX</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="add_category.php">Add Category</a>
                <a href="add_product.php">Add Product</a>
                <a href="add_customer.php">Add Customer</a>
                <a href="view_orders.php">View Orders</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="page-title">Delete Product</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">✗ <?php echo $error; ?></div>
                <a href="index.php" class="btn btn-secondary">Go Back</a>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Starbox Coffee Shop Management System. All rights reserved.</p>
    </footer>
</body>
</html>
