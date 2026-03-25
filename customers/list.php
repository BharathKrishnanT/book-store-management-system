<?php
require_once __DIR__ . '/../dbconfig.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$result = $conn->query('SELECT * FROM customers ORDER BY id DESC');

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h2>Customers</h2>
    <a class="btn" href="/BookStoreManagement/customers/add.php">Add New Customer</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                    <td class="actions">
                        <a class="btn secondary" href="/BookStoreManagement/customers/edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <a class="btn danger" href="/BookStoreManagement/customers/delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this customer?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
