<?php
require_once 'database.php';

// Get all orders with customer names using JOIN, and count items per order
$query = "SELECT o.id, o.order_date, o.total_amount, o.status, c.name as customer_name,
                 COUNT(oi.id) as item_count
          FROM orders o
          JOIN customers c ON o.customer_id = c.id
          LEFT JOIN order_items oi ON o.id = oi.order_id
          GROUP BY o.id
          ORDER BY o.order_date DESC";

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
    <title>View Orders - Starbox</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending {
            background: #fff3e0;
            color: #e65100;
        }
        .status-completed {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .status-cancelled {
            background: #ffebee;
            color: #c62828;
        }
    </style>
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
                <a href="add_order.php">Create Order</a>
                <a href="view_orders.php">View Orders</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="page-title">All Orders</h2>

            <?php
            if ($result->num_rows > 0) {
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Order ID</th>';
                echo '<th>Customer</th>';
                echo '<th>Order Date</th>';
                echo '<th>Items</th>';
                echo '<th>Total Amount</th>';
                echo '<th>Status</th>';
                echo '<th>Actions</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    $statusClass = 'status-' . strtolower($row['status']);
                    echo '<tr>';
                    echo '<td>#' . $row['id'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
                    echo '<td>' . date('M d, Y H:i', strtotime($row['order_date'])) . '</td>';
                    echo '<td>' . $row['item_count'] . ' item(s)</td>';
                    echo '<td>$' . number_format($row['total_amount'], 2) . '</td>';
                    echo '<td><span class="status-badge ' . $statusClass . '">' . ucfirst($row['status']) . '</span></td>';
                    echo '<td class="table-actions">';
                    echo '<a href="order_detail.php?id=' . $row['id'] . '" class="btn btn-secondary">View Details</a>';
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<div class="empty-state">';
                echo '<p>No orders found. <a href="add_order.php" style="color: #1b4d2e; font-weight: bold;">Create your first order</a></p>';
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
