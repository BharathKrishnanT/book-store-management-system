<?php
require_once __DIR__ . '/dbconfig.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($password) < 6) {
        $error = 'Username is required and password must be at least 6 characters.';
    } else {
        $checkStmt = $conn->prepare('SELECT id FROM admins WHERE username = ? LIMIT 1');
        $checkStmt->bind_param('s', $username);
        $checkStmt->execute();
        $exists = $checkStmt->get_result()->fetch_assoc();

        if ($exists) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
            $stmt->bind_param('ss', $username, $hash);
            if ($stmt->execute()) {
                $success = 'Admin created successfully. You can now login.';
            } else {
                $error = 'Failed to create admin.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width: 480px; margin: 2rem auto;">
    <h2>Create First Admin</h2>

    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert" style="background:#def7e5;color:#0f5132;"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" minlength="6" required>

        <button type="submit">Create Admin</button>
        <a class="btn secondary" href="/BookStoreManagement/index.php">Back to Login</a>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
