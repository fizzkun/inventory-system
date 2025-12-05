<?php
require_once 'database.php';

$success = false;
$error = '';
$customer_id = '';

// Fetch all customers for dropdown
$customers_query = "SELECT id, name FROM customers ORDER BY name";
$customers_result = $conn->query($customers_query);

// Fetch all products for order items
$products_query = "SELECT id, name, price FROM products WHERE stock_quantity > 0 ORDER BY name";
$products_result = $conn->query($products_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending';

    // Validate customer
    if ($customer_id <= 0) {
        $error = 'Please select a customer.';
    } else {
        // Get products and quantities from form
        $items = [];
        $total_amount = 0;

        if (isset($_POST['product_id']) && is_array($_POST['product_id'])) {
            foreach ($_POST['product_id'] as $idx => $product_id) {
                $product_id = intval($product_id);
                $quantity = intval($_POST['quantity'][$idx] ?? 0);

                if ($product_id > 0 && $quantity > 0) {
                    // Get product price
                    $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
                    $stmt->bind_param("i", $product_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $unit_price = $row['price'];
                        $subtotal = $unit_price * $quantity;
                        $total_amount += $subtotal;
                        
                        $items[] = [
                            'product_id' => $product_id,
                            'quantity' => $quantity,
                            'unit_price' => $unit_price,
                            'subtotal' => $subtotal
                        ];
                    }
                    $stmt->close();
                }
            }
        }

        if (empty($items)) {
            $error = 'Please add at least one product to the order.';
        } else {
            // Begin transaction
            $conn->begin_transaction();

            try {
                // Insert order
                $stmt = $conn->prepare("INSERT INTO orders (customer_id, order_date, total_amount, status) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isds", $customer_id, $order_date, $total_amount, $status);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error inserting order: " . $stmt->error);
                }

                $order_id = $conn->insert_id;
                $stmt->close();

                // Insert order items
                foreach ($items as $item) {
                    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("iiidd", $order_id, $item['product_id'], $item['quantity'], $item['unit_price'], $item['subtotal']);
                    
                    if (!$stmt->execute()) {
                        throw new Exception("Error inserting order item: " . $stmt->error);
                    }
                    $stmt->close();
                }

                // Commit transaction
                $conn->commit();
                $success = true;
                $customer_id = '';
            } catch (Exception $e) {
                // Rollback on error
                $conn->rollback();
                $error = $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order - Starbox</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-items {
            margin: 2rem 0;
        }
        .order-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            align-items: center;
        }
        .remove-item-btn {
            background: #d32f2f;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .remove-item-btn:hover {
            background: #b71c1c;
        }
        .add-item-btn {
            background: #388e3c;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            margin-bottom: 1rem;
        }
        .add-item-btn:hover {
            background: #2e7d32;
        }
        .order-summary {
            background: #f5f5f5;
            padding: 1.5rem;
            border-radius: 4px;
            margin-top: 2rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #ddd;
        }
        .summary-row.total {
            border: none;
            font-weight: bold;
            font-size: 1.2rem;
            color: #1b4d2e;
            padding-top: 1rem;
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
            <h2 class="page-title">Create New Order</h2>

            <?php if ($success): ?>
                <div class="alert alert-success">✓ Order created successfully! <a href="view_orders.php" style="color: #2e7d32; font-weight: bold;">View orders</a></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">✗ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="orderForm">
                <div class="form-group">
                    <label for="customer_id">Select Customer *</label>
                    <select id="customer_id" name="customer_id" required>
                        <option value="">-- Select a Customer --</option>
                        <?php
                        if ($customers_result->num_rows > 0) {
                            while ($cust = $customers_result->fetch_assoc()) {
                                $selected = (isset($customer_id) && $customer_id == $cust['id']) ? 'selected' : '';
                                echo '<option value="' . $cust['id'] . '" ' . $selected . '>' . htmlspecialchars($cust['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <h3 style="color: #1b4d2e; margin-top: 2rem;">Order Items</h3>
                <div class="order-items" id="orderItemsContainer">
                    <div class="order-item" data-index="0">
                        <select name="product_id[]" class="product-select" required>
                            <option value="">-- Select Product --</option>
                            <?php
                            if ($products_result->num_rows > 0) {
                                while ($prod = $products_result->fetch_assoc()) {
                                    echo '<option value="' . $prod['id'] . '" data-price="' . $prod['price'] . '">' . htmlspecialchars($prod['name']) . ' - $' . number_format($prod['price'], 2) . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <input type="number" name="quantity[]" placeholder="Qty" min="1" value="1" required>
                        <span class="item-subtotal">$0.00</span>
                        <button type="button" class="remove-item-btn" onclick="removeOrderItem(this)">Remove</button>
                    </div>
                </div>

                <button type="button" class="add-item-btn" onclick="addOrderItem()">+ Add Another Item</button>

                <div class="order-summary">
                    <div class="summary-row">
                        <span>Total Amount:</span>
                        <span id="totalAmount">$0.00</span>
                    </div>
                </div>

                <div class="btn-group" style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">Create Order</button>
                    <a href="view_orders.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Starbox Coffee Shop Management System. All rights reserved.</p>
    </footer>

    <script>
        let itemIndex = 1;
        const productOptions = `<?php
            $products_result->data_seek(0);
            $options = '<option value="">-- Select Product --</option>';
            while ($prod = $products_result->fetch_assoc()) {
                $options .= '<option value="' . $prod['id'] . '" data-price="' . $prod['price'] . '">' . htmlspecialchars($prod['name']) . ' - $' . number_format($prod['price'], 2) . '</option>';
            }
            echo $options;
        ?>`;

        function addOrderItem() {
            const container = document.getElementById('orderItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'order-item';
            newItem.dataset.index = itemIndex++;
            newItem.innerHTML = `
                <select name="product_id[]" class="product-select" required onchange="updateSubtotal(this)">
                    ${productOptions}
                </select>
                <input type="number" name="quantity[]" placeholder="Qty" min="1" value="1" required onchange="updateSubtotal(this)">
                <span class="item-subtotal">$0.00</span>
                <button type="button" class="remove-item-btn" onclick="removeOrderItem(this)">Remove</button>
            `;
            container.appendChild(newItem);
        }

        function removeOrderItem(btn) {
            btn.parentElement.remove();
            updateTotalAmount();
        }

        function updateSubtotal(element) {
            const row = element.closest('.order-item');
            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('input[type="number"]');
            const subtotalSpan = row.querySelector('.item-subtotal');

            const price = parseFloat(select.options[select.selectedIndex].dataset.price) || 0;
            const quantity = parseInt(quantityInput.value) || 0;
            const subtotal = price * quantity;

            subtotalSpan.textContent = '$' + subtotal.toFixed(2);
            updateTotalAmount();
        }

        function updateTotalAmount() {
            const items = document.querySelectorAll('.order-item .item-subtotal');
            let total = 0;
            items.forEach(item => {
                const amount = parseFloat(item.textContent.replace('$', '')) || 0;
                total += amount;
            });
            document.getElementById('totalAmount').textContent = '$' + total.toFixed(2);
        }

        // Add event listeners to initial product selects
        document.querySelectorAll('.product-select').forEach(select => {
            select.addEventListener('change', function() {
                updateSubtotal(this);
            });
        });

        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('change', function() {
                updateSubtotal(this);
            });
        });
    </script>
</body>
</html>
