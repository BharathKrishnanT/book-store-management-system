<?php
require_once __DIR__ . '/dbconfig.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: /BookStoreManagement/dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 420px; margin: 2rem auto;">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p>No admin account yet? <a href="/BookStoreManagement/setup_admin.php">Create first admin</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
