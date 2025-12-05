<?php
require_once 'database.php';

$order_id = $_GET['id'] ?? '';
$error = '';

if (empty($order_id)) {
    $error = 'Order ID is missing.';
}

// Fetch order details with customer info using JOINs
$query = "SELECT o.id, o.order_date, o.total_amount, o.status, 
                 c.id as customer_id, c.name as customer_name, c.email, c.phone, c.address
          FROM orders o
          JOIN customers c ON o.customer_id = c.id
          WHERE o.id = ?";

$order = null;
if (!empty($order_id)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
    } else {
        $error = 'Order not found.';
    }
    $stmt->close();
}

// Fetch order items with product details using JOINs
$items = [];
if (!empty($order_id) && empty($error)) {
    $items_query = "SELECT oi.id, oi.quantity, oi.unit_price, oi.subtotal,
                           p.id as product_id, p.name as product_name, p.description
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                    ORDER BY p.name";
    
    $stmt = $conn->prepare($items_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items_result = $stmt->get_result();
    
    while ($row = $items_result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Starbox</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .order-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .order-section h3 {
            color: #1b4d2e;
            margin-bottom: 1rem;
            border-bottom: 2px solid #d4a574;
            padding-bottom: 0.75rem;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: 600;
            color: #2d7a4a;
        }
        .info-value {
            color: #2c2c2c;
        }
        .order-items-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .order-items-section h3 {
            color: #1b4d2e;
            margin-bottom: 1rem;
            border-bottom: 2px solid #d4a574;
            padding-bottom: 0.75rem;
        }
        .order-totals {
            background: #f5f5f5;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 1.5rem;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #ddd;
        }
        .total-row.grand-total {
            border: none;
            font-size: 1.3rem;
            font-weight: bold;
            color: #1b4d2e;
            padding-top: 1rem;
            margin-top: 1rem;
            border-top: 2px solid #d4a574;
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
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
        @media (max-width: 768px) {
            .order-header {
                grid-template-columns: 1fr;
            }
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
            <h2 class="page-title">Order Details</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">✗ <?php echo $error; ?></div>
                <a href="view_orders.php" class="btn btn-secondary">Back to Orders</a>
            <?php elseif ($order): ?>
                <div class="order-header">
                    <div class="order-section">
                        <h3>Order Information</h3>
                        <div class="info-row">
                            <span class="info-label">Order ID:</span>
                            <span class="info-value">#<?php echo $order['id']; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Order Date:</span>
                            <span class="info-value"><?php echo date('M d, Y H:i:s', strtotime($order['order_date'])); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Total Amount:</span>
                            <span class="info-value" style="font-weight: bold; color: #2d7a4a; font-size: 1.1rem;">
                                $<?php echo number_format($order['total_amount'], 2); ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-section">
                        <h3>Customer Information</h3>
                        <div class="info-row">
                            <span class="info-label">Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['email'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['phone'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['address'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="order-items-section">
                    <h3>Order Items</h3>
                    
                    <?php if (!empty($items)): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Unit Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 40)); ?></td>
                                        <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="order-totals">
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Tax:</span>
                                <span>$0.00</span>
                            </div>
                            <div class="total-row grand-total">
                                <span>Grand Total:</span>
                                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; color: #999; padding: 2rem;">No items in this order.</p>
                    <?php endif; ?>
                </div>

                <a href="view_orders.php" class="btn btn-secondary">Back to Orders</a>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Starbox Coffee Shop Management System. All rights reserved.</p>
    </footer>
</body>
</html>
