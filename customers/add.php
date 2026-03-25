<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $error = 'Name is required.';
    } else {
        $stmt = $conn->prepare('INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $phone);
        if ($stmt->execute()) {
            header('Location: /BookStoreManagement/customers/list.php');
            exit;
        }
        $error = 'Failed to save customer.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Add Customer</h2>
    <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone</label>
        <input type="text" name="phone">

        <button type="submit">Save</button>
        <a class="btn secondary" href="/BookStoreManagement/customers/list.php">Cancel</a>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
