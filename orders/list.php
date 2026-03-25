<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$sql = 'SELECT o.id, o.order_date, o.total_amount, o.payment_method, c.name AS customer_name
        FROM orders o
        INNER JOIN customers c ON c.id = o.customer_id
        ORDER BY o.id DESC';
$result = $conn->query($sql);

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Orders</h2>
    <a class="btn" href="/BookStoreManagement/orders/add.php">Create New Order</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Billing Method</th>
                <th>Date</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_method'] ?? 'Cash'); ?></td>
                    <td><?php echo htmlspecialchars($row['order_date']); ?></td>
                    <td><?php echo number_format((float)$row['total_amount'], 2); ?></td>
                    <td class="actions">
                        <a class="btn danger" href="/BookStoreManagement/orders/delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this order? Stock will not be restored.');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
