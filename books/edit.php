<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    header('Location: /BookStoreManagement/books/list.php');
    exit;
}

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
        $update = $conn->prepare('UPDATE books SET title = ?, author = ?, isbn = ?, price = ?, stock = ? WHERE id = ?');
        $update->bind_param('sssdii', $title, $author, $isbn, $price, $stock, $id);
        if ($update->execute()) {
            header('Location: /BookStoreManagement/books/list.php');
            exit;
        }
        $error = 'Failed to update book.';
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Edit Book</h2>
    <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

        <label>ISBN</label>
        <input type="text" name="isbn" value="<?php echo htmlspecialchars($book['isbn'] ?? ''); ?>">

        <label>Price</label>
        <input type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($book['price']); ?>" required>

        <label>Stock</label>
        <input type="number" name="stock" min="0" value="<?php echo (int)$book['stock']; ?>" required>

        <button type="submit">Update</button>
        <a class="btn secondary" href="/BookStoreManagement/books/list.php">Cancel</a>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
