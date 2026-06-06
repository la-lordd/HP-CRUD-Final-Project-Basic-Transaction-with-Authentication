<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . ($_SESSION['user_role'] === 'admin' ? 'admin/dashboard.php' : 'donor/dashboard.php'));
    exit();
}

// Check Remember Me cookie
$remembered_email = '';
if (isset($_COOKIE['remember_email'])) {
    $remembered_email = sanitize($_COOKIE['remember_email']);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);

    // Validation
    if (empty($email))    $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';

    if (empty($errors)) {
        $db = getDB();

        // Fetch user by email — Prepared Statement
        $stmt = $db->prepare("SELECT id, full_name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['user_role'] = $user['role'];

            // Update last login
            $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

            // Remember Me Cookie (30 days)
            if ($remember) {
                setcookie('remember_email', $email, time() + (30 * 24 * 3600), '/');
            } else {
                // Clear cookie if unchecked
                setcookie('remember_email', '', time() - 3600, '/');
            }

            // Cookie: Last Login timestamp
            setcookie('last_login', date('M d, Y g:i A'), time() + (365 * 24 * 3600), '/');

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            header('Location: ' . BASE_URL . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'donor/dashboard.php'));
            exit();
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="drop">🩸</div>
            <h1>LifeFlow</h1>
            <p>Blood Donation Management System</p>
        </div>

        <h5 class="mb-1" style="font-family:'Playfair Display',serif;color:var(--blood-red)">Welcome Back</h5>
        <p class="text-muted small mb-3">Sign in to continue</p>

        <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?> flash-alert">
                <i class="bi bi-check-circle me-2"></i><?= sanitize($flash['msg']) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger flash-alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php foreach ($errors as $e): ?><?= sanitize($e) ?><br><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_COOKIE['last_login'])): ?>
            <div class="alert alert-info py-2 small">
                <i class="bi bi-clock me-1"></i>Last login: <strong><?= sanitize($_COOKIE['last_login']) ?></strong>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                        value="<?= sanitize($remembered_email) ?>" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Your password" required>
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember_me" id="remember"
                        <?= !empty($remembered_email) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="remember">Remember Me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-blood w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <hr>
        <p class="text-center text-muted small mb-0">
            No account yet? <a href="<?= BASE_URL ?>register.php" class="text-danger fw-bold">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
