<?php
require_once '../includes/config.php';
requireAdmin();

$db = getDB();
$errors = [];

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $uid    = (int)($_POST['user_id'] ?? 0);

    if ($action === 'delete' && $uid && $uid !== $_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$uid]);
        setFlash('success', 'User deleted.');
    } elseif ($action === 'toggle_role' && $uid) {
        $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $cur = $stmt->fetchColumn();
        $new = ($cur === 'admin') ? 'donor' : 'admin';
        $db->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$new, $uid]);
        setFlash('success', "User role updated to $new.");
    }
    header('Location: users.php');
    exit();
}

// Search
$search = trim($_GET['search'] ?? '');
$params = [];
$where  = '';
if ($search) {
    $where  = "WHERE full_name LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$stmt = $db->prepare("SELECT *, (SELECT COUNT(*) FROM donations WHERE donor_id=users.id) AS donation_count FROM users $where ORDER BY created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();

$pageTitle = 'Manage Users';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>
        <div class="col-md-10 main-content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?> flash-alert"><?= sanitize($flash['msg']) ?></div>
            <?php endif; ?>

            <div class="page-header">
                <h2>Manage Users</h2>
                <p>View and manage all registered accounts</p>
            </div>

            <!-- Search -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?= sanitize($search) ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-blood w-100">Search</button>
                        </div>
                        <div class="col-md-2">
                            <a href="users.php" class="btn btn-outline-secondary w-100">Clear</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span><i class="bi bi-people me-2 text-danger"></i>All Users (<?= count($users) ?>)</span>
                    <a href="../register.php" target="_blank" class="btn btn-sm btn-outline-blood">
                        <i class="bi bi-person-plus me-1"></i> Add User
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Donations</th>
                                <th>Last Login</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= sanitize($u['full_name']) ?></strong></td>
                                <td class="text-muted small"><?= sanitize($u['email']) ?></td>
                                <td>
                                    <span class="badge <?= $u['role']==='admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td><?= $u['donation_count'] ?></td>
                                <td class="text-muted small">
                                    <?= $u['last_login'] ? date('M d, Y', strtotime($u['last_login'])) : 'Never' ?>
                                </td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            <input type="hidden" name="action" value="toggle_role">
                                            <button class="btn btn-sm btn-outline-warning" title="Toggle Role">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                        <?php if ($u['role'] !== 'admin'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button class="btn btn-sm btn-danger btn-delete" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <?php else: ?>
                                        <span class="badge bg-light text-muted">You</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
