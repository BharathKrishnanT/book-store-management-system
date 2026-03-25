<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$customerResult = $conn->query('SELECT id, name FROM customers ORDER BY name ASC');
$bookResult = $conn->query('SELECT id, title, price, stock FROM books WHERE stock > 0 ORDER BY title ASC');

$customers = [];
while ($row = $customerResult->fetch_assoc()) {
    $customers[] = $row;
}

$availableBooks = [];
while ($row = $bookResult->fetch_assoc()) {
    $availableBooks[] = $row;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $bookId = (int)($_POST['book_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $paymentMethod = trim($_POST['payment_method'] ?? 'Cash');
    $allowedPaymentMethods = ['Cash', 'Card', 'UPI', 'NetBanking'];

    if ($customerId <= 0 || $bookId <= 0 || $quantity <= 0 || !in_array($paymentMethod, $allowedPaymentMethods, true)) {
        $error = 'Customer, book, payment method, and valid quantity are required.';
    } else {
        $bookStmt = $conn->prepare('SELECT price, stock FROM books WHERE id = ?');
        $bookStmt->bind_param('i', $bookId);
        $bookStmt->execute();
        $book = $bookStmt->get_result()->fetch_assoc();

        if (!$book) {
            $error = 'Selected book not found.';
        } elseif ((int)$book['stock'] < $quantity) {
            $error = 'Not enough stock for selected quantity.';
        } else {
            $unitPrice = (float)$book['price'];
            $subtotal = $unitPrice * $quantity;
            $tax = $subtotal * 0.05;
            $total = $subtotal + $tax;

            $conn->begin_transaction();
            try {
                $orderStmt = $conn->prepare('INSERT INTO orders (customer_id, total_amount, payment_method) VALUES (?, ?, ?)');
                $orderStmt->bind_param('ids', $customerId, $total, $paymentMethod);
                $orderStmt->execute();
                $orderId = $conn->insert_id;

                $itemStmt = $conn->prepare('INSERT INTO order_items (order_id, book_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
                $itemStmt->bind_param('iiid', $orderId, $bookId, $quantity, $unitPrice);
                $itemStmt->execute();

                $stockStmt = $conn->prepare('UPDATE books SET stock = stock - ? WHERE id = ?');
                $stockStmt->bind_param('ii', $quantity, $bookId);
                $stockStmt->execute();

                $conn->commit();
                header('Location: /BookStoreManagement/orders/list.php');
                exit;
            } catch (Throwable $e) {
                $conn->rollback();
                $error = 'Failed to create order.';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Available Books</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Price</th>
                <th>Available Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($availableBooks) === 0): ?>
                <tr>
                    <td colspan="3">No books available in stock.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($availableBooks as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo number_format((float)$book['price'], 2); ?></td>
                        <td><?php echo (int)$book['stock']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Create Order</h2>
    <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="post">
        <label>Customer</label>
        <select name="customer_id" required>
            <option value="">Select customer</option>
            <?php foreach ($customers as $customer): ?>
                <option value="<?php echo (int)$customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Book</label>
        <select name="book_id" id="book_id" required>
            <option value="">Select book</option>
            <?php foreach ($availableBooks as $book): ?>
                <option value="<?php echo (int)$book['id']; ?>" data-price="<?php echo htmlspecialchars((string)$book['price']); ?>">
                    <?php echo htmlspecialchars($book['title']); ?> (Stock: <?php echo (int)$book['stock']; ?>, Price: <?php echo number_format((float)$book['price'], 2); ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Quantity</label>
        <input type="number" name="quantity" id="quantity" min="1" required>

        <label>Billing Method</label>
        <select name="payment_method" required>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="UPI">UPI</option>
            <option value="NetBanking">NetBanking</option>
        </select>

        <div class="card" style="margin-top:1rem;">
            <h3>Billing Summary (Estimate)</h3>
            <p>Subtotal: Rs. <span id="subtotal">0.00</span></p>
            <p>GST (5%): Rs. <span id="tax">0.00</span></p>
            <p><strong>Total: Rs. <span id="total">0.00</span></strong></p>
        </div>

        <button type="submit">Create Order</button>
        <a class="btn secondary" href="/BookStoreManagement/orders/list.php">Cancel</a>
    </form>
</div>
<script>
    (function () {
        const bookSelect = document.getElementById('book_id');
        const qtyInput = document.getElementById('quantity');
        const subtotalEl = document.getElementById('subtotal');
        const taxEl = document.getElementById('tax');
        const totalEl = document.getElementById('total');

        function updateBilling() {
            const option = bookSelect.options[bookSelect.selectedIndex];
            const price = option ? parseFloat(option.getAttribute('data-price') || '0') : 0;
            const qty = parseInt(qtyInput.value || '0', 10);
            const subtotal = price * (Number.isNaN(qty) ? 0 : qty);
            const tax = subtotal * 0.05;
            const total = subtotal + tax;

            subtotalEl.textContent = subtotal.toFixed(2);
            taxEl.textContent = tax.toFixed(2);
            totalEl.textContent = total.toFixed(2);
        }

        bookSelect.addEventListener('change', updateBilling);
        qtyInput.addEventListener('input', updateBilling);
        updateBilling();
    })();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
