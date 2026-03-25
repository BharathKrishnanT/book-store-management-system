<?php
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];
session_destroy();

header('Location: /BookStoreManagement/index.php');
exit;
?>
