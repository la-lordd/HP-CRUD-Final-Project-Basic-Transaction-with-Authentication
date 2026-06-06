<?php
require_once '../includes/config.php';
requireLogin();

if ($_SESSION['user_role'] === 'admin') {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit();
}

$db  = getDB();
$uid = $_SESSION['user_id'];

// Donor stats
$myTotal    = $db->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ?");
$myTotal->execute([$uid]); $myTotal = $myTotal->fetchColumn();

$myApproved = $db->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? AND status='approved'");
$myApproved->execute([$uid]); $myApproved = $myApproved->fetchColumn();

$myUnits    = $db->prepare("SELECT COALESCE(SUM(units),0) FROM donations WHERE donor_id = ? AND status='approved'");
$myUnits->execute([$uid]); $myUnits = $myUnits->fetchColumn();

// Recent 5
$recentStmt = $db->prepare("SELECT * FROM donations WHERE donor_id = ? ORDER BY created_at DESC LIMIT 5");
$recentStmt->execute([$uid]);
$recent = $recentStmt->fetchAll();

$pageTitle = 'My Dashboard';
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
                <h2>Welcome, <?= sanitize($_SESSION['user_name']) ?>!</h2>
                <p>Track your blood donation history and contribute to saving lives</p>
            </div>

            <!-- Donor Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card bg-blood">
                        <div class="stat-icon">🩸</div>
                        <div class="stat-number"><?= $myTotal ?></div>
                        <div class="small mt-1 opacity-75">Total Donations</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-teal">
                        <div class="stat-icon"><i class="bi bi-check-circle text-white"></i></div>
                        <div class="stat-number"><?= $myApproved ?></div>
                        <div class="small mt-1 opacity-75">Approved</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card bg-navy">
                        <div class="stat-icon"><i class="bi bi-droplet text-white"></i></div>
                        <div class="stat-number"><?= number_format($myUnits, 1) ?></div>
                        <div class="small mt-1 opacity-75">Units Donated</div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="card mb-4" style="background:linear-gradient(135deg,#FADBD8,#F9EBEA);border-left:4px solid var(--blood-red)">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-danger fw-bold"><i class="bi bi-heart-fill me-2"></i>Every Drop Counts</h6>
                        <p class="mb-0 text-muted small">One donation can save up to 3 lives. Log your next donation!</p>
                    </div>
                    <a href="add_donation.php" class="btn btn-blood">
                        <i class="bi bi-plus-circle me-1"></i> Donate Now
                    </a>
                </div>
            </div>

            <!-- Recent Donations -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2 text-danger"></i>Recent Donations</span>
                    <a href="my_donations.php" class="btn btn-sm btn-outline-blood">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Blood Type</th><th>Units</th><th>Hospital</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">
                                    No donations yet. <a href="add_donation.php" class="text-danger">Add your first!</a>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($recent as $r): ?>
                                <tr>
                                    <td><span class="blood-badge"><?= $r['blood_type'] ?></span></td>
                                    <td><?= $r['units'] ?></td>
                                    <td><?= sanitize($r['hospital']) ?></td>
                                    <td><?= date('M d, Y', strtotime($r['donation_date'])) ?></td>
                                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
