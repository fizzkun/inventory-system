<?php
// Include database connection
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Starbox - Coffee Shop Management System</title>
    <link rel="stylesheet" href="style.css">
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
            <h2 class="page-title">Welcome to Starbox Coffee Shop Management</h2>
            
            <div class="grid">
                <div class="card">
                    <div class="card-header">
                        <h3>📊 System Overview</h3>
                    </div>
                    <div class="card-body">
                        <p>Manage your coffee shop inventory, customers, and orders efficiently with our complete management system.</p>
                        <ul style="margin-top: 1rem; padding-left: 1.5rem;">
                            <li>✓ Complete Product Inventory Management</li>
                            <li>✓ Customer Management</li>
                            <li>✓ Order Processing & Tracking</li>
                            <li>✓ Real-time Stock Updates</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>🚀 Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <p style="margin-bottom: 1rem;">Get started quickly:</p>
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <a href="add_product.php" class="btn btn-primary">Add New Product</a>
                            <a href="add_order.php" class="btn btn-secondary">Create New Order</a>
                            <a href="add_customer.php" class="btn btn-success">Add Customer</a>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="page-title">Featured Products</h2>
            
            <?php
            if ($result->num_rows > 0) {
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Product Name</th>';
                echo '<th>Category</th>';
                echo '<th>Description</th>';
                echo '<th>Price</th>';
                echo '<th>Stock</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                    echo '<td><span style="background: #2d7a4a; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">' . htmlspecialchars($row['category_name']) . '</span></td>';
                    echo '<td>' . htmlspecialchars(substr($row['description'], 0, 50)) . '...</td>';
                    echo '<td>$' . number_format($row['price'], 2) . '</td>';
                    echo '<td>' . $row['stock_quantity'] . ' units</td>';
                    echo '<td class="table-actions">';
                    echo '<a href="edit_product.php?id=' . $row['id'] . '" class="btn btn-secondary">Edit</a>';
                    echo '<a href="delete_product.php?id=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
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
