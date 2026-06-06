<?php
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

// Search & Filter
$search = trim($_GET['search'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$filterBlood  = $_GET['blood_type'] ?? '';

// Pagination
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

// Build query with Prepared Statements
$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = "(d.donor_name LIKE ? OR d.hospital LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterStatus !== '') {
    $where[]  = "d.status = ?";
    $params[] = $filterStatus;
}
if ($filterBlood !== '') {
    $where[]  = "d.blood_type = ?";
    $params[] = $filterBlood;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countStmt = $db->prepare("SELECT COUNT(*) FROM donations d JOIN users u ON d.donor_id=u.id $whereSQL");
$countStmt->execute($params);
$totalRows  = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

// Fetch page
$stmt = $db->prepare("SELECT d.*, u.email FROM donations d JOIN users u ON d.donor_id=u.id $whereSQL ORDER BY d.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$donations = $stmt->fetchAll();

// Quick approve/reject/delete handlers
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $db->prepare("UPDATE donations SET status='approved' WHERE id=?")->execute([$id]);
        setFlash('success', 'Donation approved.');
    } elseif ($action === 'reject') {
        $db->prepare("UPDATE donations SET status='rejected' WHERE id=?")->execute([$id]);
        setFlash('warning', 'Donation rejected.');
    } elseif ($action === 'delete') {
        $db->prepare("DELETE FROM donations WHERE id=?")->execute([$id]);
        setFlash('success', 'Donation record deleted.');
    }
    header('Location: donations.php');
    exit();
}

$pageTitle = 'All Donations';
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
                <h2>All Donations</h2>
                <p>Manage and review all blood donation records</p>
            </div>

            <!-- Search & Filter Bar -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <form method="GET" action="" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label mb-1">Search</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Donor, hospital, email..." value="<?= sanitize($search) ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="pending"  <?= $filterStatus==='pending'  ? 'selected':'' ?>>Pending</option>
                                <option value="approved" <?= $filterStatus==='approved' ? 'selected':'' ?>>Approved</option>
                                <option value="rejected" <?= $filterStatus==='rejected' ? 'selected':'' ?>>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1">Blood Type</label>
                            <select name="blood_type" class="form-select">
                                <option value="">All</option>
                                <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                                    <option value="<?= $bt ?>" <?= $filterBlood===$bt ? 'selected':'' ?>><?= $bt ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-blood w-100">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                        </div>
                        <div class="col-md-2">
                            <a href="donations.php" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-x-circle me-1"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Actions bar -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">
                    Showing <?= count($donations) ?> of <?= $totalRows ?> records
                </span>
                <a href="add_donation.php" class="btn btn-blood">
                    <i class="bi bi-plus-circle me-1"></i> Add Donation
                </a>
            </div>

            <!-- Table -->
            <div class="card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Donor Name</th>
                                <th>Email</th>
                                <th>Blood Type</th>
                                <th>Units</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($donations)): ?>
                                <tr><td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>No records found
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($donations as $i => $d): ?>
                                <tr>
                                    <td class="text-muted small"><?= $offset + $i + 1 ?></td>
                                    <td><strong><?= sanitize($d['donor_name']) ?></strong></td>
                                    <td class="text-muted small"><?= sanitize($d['email']) ?></td>
                                    <td><span class="blood-badge"><?= $d['blood_type'] ?></span></td>
                                    <td><?= $d['units'] ?></td>
                                    <td><?= sanitize($d['hospital']) ?></td>
                                    <td><?= date('M d, Y', strtotime($d['donation_date'])) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $d['status'] ?>">
                                            <?= ucfirst($d['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <a href="edit_donation.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <?php if ($d['status'] === 'pending'): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button class="btn btn-sm btn-success" title="Approve">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button class="btn btn-sm btn-warning" title="Reject">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button class="btn btn-sm btn-danger btn-delete" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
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
                    <li class="page-item <?= $page<=1 ? 'disabled':'' ?>">
                        <a class="page-link" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= $filterStatus ?>&blood_type=<?= $filterBlood ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p===$page ? 'active':'' ?>">
                        <a class="page-link" href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= $filterStatus ?>&blood_type=<?= $filterBlood ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page>=$totalPages ? 'disabled':'' ?>">
                        <a class="page-link" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= $filterStatus ?>&blood_type=<?= $filterBlood ?>">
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
