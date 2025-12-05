<?php
require_once 'database.php';

$success = false;
$error = '';
$product_id = $_GET['id'] ?? '';

// Fetch all categories for dropdown
$categories_query = "SELECT id, name FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);

    if (empty($name)) {
        $error = 'Product name is required.';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0.';
    } elseif ($category_id <= 0) {
        $error = 'Please select a category.';
    } elseif (empty($product_id)) {
        $error = 'Product ID is missing.';
    } else {
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, stock_quantity = ? WHERE id = ?");
        $stmt->bind_param("ssdiii", $name, $description, $price, $category_id, $stock_quantity, $product_id);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
} else {
    // Fetch product details
    if (!empty($product_id)) {
        $stmt = $conn->prepare("SELECT name, description, price, category_id, stock_quantity FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $description = $row['description'];
            $price = $row['price'];
            $category_id = $row['category_id'];
            $stock_quantity = $row['stock_quantity'];
        } else {
            $error = 'Product not found.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Starbox</title>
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
            <h2 class="page-title">Edit Product</h2>

            <?php if ($success): ?>
                <div class="alert alert-success">✓ Product updated successfully!</div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">✗ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Select a Category --</option>
                        <?php
                        // Reset the pointer
                        $categories_result->data_seek(0);
                        if ($categories_result->num_rows > 0) {
                            while ($cat = $categories_result->fetch_assoc()) {
                                $selected = (isset($category_id) && $category_id == $cat['id']) ? 'selected' : '';
                                echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . htmlspecialchars($cat['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Price (USD) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($price ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="stock_quantity">Stock Quantity</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" min="0" value="<?php echo htmlspecialchars($stock_quantity ?? '0'); ?>">
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Starbox Coffee Shop Management System. All rights reserved.</p>
    </footer>
</body>
</html>
