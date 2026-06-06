<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . ($_SESSION['user_role'] === 'admin' ? 'admin/dashboard.php' : 'donor/dashboard.php'));
    exit();
}

$errors = [];
$values = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $role      = $_POST['role'] ?? 'donor';

    // Validation
    if (empty($full_name))          $errors[] = 'Full name is required.';
    elseif (strlen($full_name) < 3) $errors[] = 'Full name must be at least 3 characters.';

    if (empty($email))                       $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';

    if (empty($password))                    $errors[] = 'Password is required.';
    elseif (strlen($password) < 6)           $errors[] = 'Password must be at least 6 characters.';

    if ($password !== $confirm)              $errors[] = 'Passwords do not match.';

    if (!in_array($role, ['admin', 'donor'])) $role = 'donor';

    $values = ['full_name' => $full_name, 'email' => $email];

    if (empty($errors)) {
        $db = getDB();

        // Check email uniqueness — Prepared Statement
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            // Hash password (password_hash)
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            // Insert user — Prepared Statement
            $stmt = $db->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $hashed, $role]);

            setFlash('success', 'Registration successful! You can now log in.');
            header('Location: ' . BASE_URL . 'login.php');
            exit();
        }
    }
}

$pageTitle = 'Register';
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="drop">🩸</div>
            <h1>LifeFlow</h1>
            <p>Blood Donation Management System</p>
        </div>

        <h5 class="mb-1" style="font-family:'Playfair Display',serif;color:var(--blood-red)">Create Account</h5>
        <p class="text-muted small mb-3">Join our community of life-savers</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger flash-alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $e): ?>
                        <li><?= sanitize($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="full_name" class="form-control"
                        value="<?= sanitize($values['full_name']) ?>" placeholder="Juan Dela Cruz" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                        value="<?= sanitize($values['email']) ?>" placeholder="you@example.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Register as</label>
                <select name="role" class="form-select">
                    <option value="donor">Donor</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <button type="submit" class="btn btn-blood w-100 py-2">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
        </form>

        <hr>
        <p class="text-center text-muted small mb-0">
            Already have an account? <a href="<?= BASE_URL ?>login.php" class="text-danger fw-bold">Sign In</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
