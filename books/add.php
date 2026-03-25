<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($title === '' || $author === '') {
        $error = 'Title and author are required.';
    } else {
        $stmt = $conn->prepare('INSERT INTO books (title, author, isbn, price, stock) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssdi', $title, $author, $isbn, $price, $stock);
        if ($stmt->execute()) {
            header('Location: /BookStoreManagement/books/list.php');
            exit;
        }
        $error = 'Failed to save book. ISBN may already exist.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Add Book</h2>
    <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Author</label>
        <input type="text" name="author" required>

        <label>ISBN</label>
        <input type="text" name="isbn">

        <label>Price</label>
        <input type="number" name="price" step="0.01" min="0" required>

        <label>Stock</label>
        <input type="number" name="stock" min="0" required>

        <button type="submit">Save</button>
        <a class="btn secondary" href="/BookStoreManagement/books/list.php">Cancel</a>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
