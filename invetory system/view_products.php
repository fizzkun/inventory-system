<?php
require_once 'database.php';

// Get all products with their categories using JOIN
$query = "SELECT p.id, p.name, p.description, p.price, p.stock_quantity, c.name as category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id 
          ORDER BY c.name, p.name";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Group products by category
$products_by_category = [];
while ($row = $result->fetch_assoc()) {
    $category = $row['category_name'];
    if (!isset($products_by_category[$category])) {
        $products_by_category[$category] = [];
    }
    $products_by_category[$category][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Starbox Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .category-section {
            margin-bottom: 3rem;
        }
        .category-title {
            color: #1b4d2e;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #d4a574;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }
        .product-header {
            background: linear-gradient(135deg, #2d7a4a 0%, #1b4d2e 100%);
            color: white;
            padding: 1rem;
            flex-grow: 1;
        }
        .product-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .product-description {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 1rem;
        }
        .product-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #d4a574;
        }
        .stock-status {
            font-size: 0.85rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
        }
        .stock-available {
            background: #4caf50;
            color: white;
        }
        .stock-low {
            background: #ff9800;
            color: white;
        }
        .stock-out {
            background: #f44336;
            color: white;
        }
        .product-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .product-actions {
            display: flex;
            gap: 0.5rem;
        }
        .product-actions .btn {
            flex: 1;
            padding: 0.5rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>☕ STARBOX</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="view_products.php">Menu</a>
                <a href="add_category.php">Add Category</a>
                <a href="add_product.php">Add Product</a>
                <a href="add_customer.php">Add Customer</a>
                <a href="add_order.php">Create Order</a>
                <a href="view_orders.php">View Orders</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="page-title">Our Menu</h2>

            <?php
            if (!empty($products_by_category)) {
                foreach ($products_by_category as $category => $products) {
                    echo '<div class="category-section">';
                    echo '<h3 class="category-title">' . htmlspecialchars($category) . '</h3>';
                    echo '<div class="products-grid">';

                    foreach ($products as $product) {
                        $stock_status = 'stock-out';
                        $stock_text = 'Out of Stock';
                        
                        if ($product['stock_quantity'] > 10) {
                            $stock_status = 'stock-available';
                            $stock_text = 'In Stock (' . $product['stock_quantity'] . ')';
                        } elseif ($product['stock_quantity'] > 0) {
                            $stock_status = 'stock-low';
                            $stock_text = 'Low Stock (' . $product['stock_quantity'] . ')';
                        }

                        echo '<div class="product-card">';
                        echo '<div class="product-header">';
                        echo '<div class="product-name">' . htmlspecialchars($product['name']) . '</div>';
                        echo '<div class="product-description">' . htmlspecialchars(substr($product['description'], 0, 60)) . '</div>';
                        echo '<div class="product-info">';
                        echo '<span class="product-price">$' . number_format($product['price'], 2) . '</span>';
                        echo '<span class="stock-status ' . $stock_status . '">' . $stock_text . '</span>';
                        echo '</div>';
                        echo '</div>';
                        echo '<div class="product-body">';
                        echo '<p style="color: #666; font-size: 0.95rem;">' . htmlspecialchars($product['description']) . '</p>';
                        echo '<div class="product-actions">';
                        echo '<a href="edit_product.php?id=' . $product['id'] . '" class="btn btn-secondary">Edit</a>';
                        echo '<a href="delete_product.php?id=' . $product['id'] . '" class="btn btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }

                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="empty-state">';
                echo '<p>No products found. <a href="add_product.php" style="color: #1b4d2e; font-weight: bold;">Add your first product</a></p>';
                echo '</div>';
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Starbox Coffee Shop Management System. All rights reserved.</p>
    </footer>
</body>
</html>
