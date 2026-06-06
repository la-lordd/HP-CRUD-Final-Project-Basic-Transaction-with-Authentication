<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . 'donor/dashboard.php');
    }
} else {
    header('Location: ' . BASE_URL . 'login.php');
}
exit();
?>
