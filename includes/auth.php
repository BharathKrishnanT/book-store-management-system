<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void
{
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /BookStoreManagement/index.php');
        exit;
    }
}
?>
