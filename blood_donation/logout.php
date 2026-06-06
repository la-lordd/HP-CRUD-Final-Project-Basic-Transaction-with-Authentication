<?php
require_once 'includes/config.php';

// Destroy session
$_SESSION = [];
session_destroy();

// Redirect to login
header('Location: ' . BASE_URL . 'login.php');
exit();
?>
