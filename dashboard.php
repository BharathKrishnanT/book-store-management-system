<?php
require_once __DIR__ . '/dbconfig.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$books = $conn->query('SELECT COUNT(*) AS total FROM books')->fetch_assoc()['total'] ?? 0;
$customers = $conn->query('SELECT COUNT(*) AS total FROM customers')->fetch_assoc()['total'] ?? 0;
$orders = $conn->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'] ?? 0;
$revenue = $conn->query('SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders')->fetch_assoc()['total'] ?? 0;

include __DIR__ . '/includes/header.php';
?>
<h1>Dashboard</h1>
<div class="grid">
    <div class="card stat"><h3>Total Books</h3><p><?php echo (int)$books; ?></p></div>
    <div class="card stat"><h3>Total Customers</h3><p><?php echo (int)$customers; ?></p></div>
    <div class="card stat"><h3>Total Orders</h3><p><?php echo (int)$orders; ?></p></div>
    <div class="card stat"><h3>Total Revenue</h3><p>Rs. <?php echo number_format((float)$revenue, 2); ?></p></div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div class="actions">
        <a class="btn" href="/BookStoreManagement/books/add.php">Add Book</a>
        <a class="btn" href="/BookStoreManagement/customers/add.php">Add Customer</a>
        <a class="btn" href="/BookStoreManagement/orders/add.php">Create Order</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
