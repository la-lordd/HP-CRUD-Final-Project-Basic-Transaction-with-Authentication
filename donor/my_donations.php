<?php
require_once '../includes/config.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];

// Handle delete (donor can only delete their own PENDING)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $did = (int)($_POST['id'] ?? 0);
    // Prepared: only delete if belongs to user AND status is pending
    $stmt = $db->prepare("DELETE FROM donations WHERE id = ? AND donor_id = ? AND status = 'pending'");
    $stmt->execute([$did, $uid]);
    setFlash('success', 'Donation removed.');
    header('Location: my_donations.php');
    exit();
}

// Search
$search = trim($_GET['search'] ?? '');
$params = [$uid];
$searchSQL = '';
if ($search !== '') {
    $searchSQL = "AND (hospital LIKE ? OR blood_type LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Pagination
$perPage = 8;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

$countStmt = $db->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? $searchSQL");
$countStmt->execute($params);
$total      = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $db->prepare("SELECT * FROM donations WHERE donor_id = ? $searchSQL ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$donations = $stmt->fetchAll();

$pageTitle = 'My Donations';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_donor.php'; ?>
        <div class="col-md-10 main-content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?> flash-alert"><?= sanitize($flash['msg']) ?></div>
            <?php endif; ?>

            <div class="page-header">
                <h2>My Donations</h2>
                <p>Your complete blood donation history</p>
            </div>

            <!-- Search -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <form method="GET" class="row g-2">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search by hospital or blood type..." value="<?= sanitize($search) ?>">
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-blood">Search</button>
                        </div>
                        <div class="col-auto">
                            <a href="my_donations.php" class="btn btn-outline-secondary">Clear</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted small"><?= $total ?> record(s)</span>
                <a href="add_donation.php" class="btn btn-blood">
                    <i class="bi bi-plus-circle me-1"></i> Add Donation
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>#</th><th>Blood Type</th><th>Units</th><th>Hospital</th><th>Date</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($donations)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>No donations found
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($donations as $i => $d): ?>
                                <tr>
                                    <td class="text-muted small"><?= $offset + $i + 1 ?></td>
                                    <td><span class="blood-badge"><?= $d['blood_type'] ?></span></td>
                                    <td><?= $d['units'] ?></td>
                                    <td><?= sanitize($d['hospital']) ?></td>
                                    <td><?= date('M d, Y', strtotime($d['donation_date'])) ?></td>
                                    <td><span class="badge badge-<?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <?php if ($d['status'] === 'pending'): ?>
                                            <a href="edit_donation.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button class="btn btn-sm btn-danger btn-delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                            <?php else: ?>
                                            <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-3">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page<=1?'disabled':'' ?>">
                        <a class="page-link" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p===$page?'active':'' ?>">
                        <a class="page-link" href="?page=<?= $p ?>&search=<?= urlencode($search) ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page>=$totalPages?'disabled':'' ?>">
                        <a class="page-link" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
