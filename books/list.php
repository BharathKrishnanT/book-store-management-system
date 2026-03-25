<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$result = $conn->query('SELECT * FROM books ORDER BY id DESC');

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Books</h2>
    <a class="btn" href="/BookStoreManagement/books/add.php">Add New Book</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                    <td><?php echo htmlspecialchars($row['isbn'] ?? ''); ?></td>
                    <td><?php echo number_format((float)$row['price'], 2); ?></td>
                    <td><?php echo (int)$row['stock']; ?></td>
                    <td class="actions">
                        <a class="btn secondary" href="/BookStoreManagement/books/edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <a class="btn danger" href="/BookStoreManagement/books/delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this book?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
