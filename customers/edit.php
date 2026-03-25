<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM customers WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

if (!$customer) {
    header('Location: /BookStoreManagement/customers/list.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $error = 'Name is required.';
    } else {
        $update = $conn->prepare('UPDATE customers SET name = ?, email = ?, phone = ? WHERE id = ?');
        $update->bind_param('sssi', $name, $email, $phone, $id);
        if ($update->execute()) {
            header('Location: /BookStoreManagement/customers/list.php');
            exit;
        }
        $error = 'Failed to update customer.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Edit Customer</h2>
    <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($customer['email'] ?? ''); ?>">

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>">

        <button type="submit">Update</button>
        <a class="btn secondary" href="/BookStoreManagement/customers/list.php">Cancel</a>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
