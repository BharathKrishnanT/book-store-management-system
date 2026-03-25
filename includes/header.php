<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store Management</title>
    <link rel="stylesheet" href="/BookStoreManagement/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand">Book Store Management</div>
        <?php if (isset($_SESSION['admin_id'])): ?>
            <nav>
                <a href="/BookStoreManagement/dashboard.php">Dashboard</a>
                <a href="/BookStoreManagement/books/list.php">Books</a>
                <a href="/BookStoreManagement/customers/list.php">Customers</a>
                <a href="/BookStoreManagement/orders/list.php">Orders</a>
                <a href="/BookStoreManagement/logout.php">Logout</a>
            </nav>
        <?php endif; ?>
    </header>
    <main class="container">
