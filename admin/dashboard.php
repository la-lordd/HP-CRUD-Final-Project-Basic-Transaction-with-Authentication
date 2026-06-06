<?php
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

// Stats
$totalDonors   = $db->query("SELECT COUNT(*) FROM users WHERE role='donor'")->fetchColumn();
$totalDonations= $db->query("SELECT COUNT(*) FROM donations")->fetchColumn();
$totalUnits    = $db->query("SELECT SUM(units) FROM donations WHERE status='approved'")->fetchColumn() ?? 0;
$pending       = $db->query("SELECT COUNT(*) FROM donations WHERE status='pending'")->fetchColumn();

// Recent donations
$recent = $db->query("SELECT d.*, u.email FROM donations d JOIN users u ON d.donor_id=u.id ORDER BY d.created_at DESC LIMIT 5")->fetchAll();

// Blood type stats
$bloodStats = $db->query("SELECT blood_type, SUM(units) as total FROM donations WHERE status='approved' GROUP BY blood_type")->fetchAll();

$pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <div class="col-md-10 main-content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?> flash-alert">
                    <?= sanitize($flash['msg']) ?>
                </div>
            <?php endif; ?>

            <div class="page-header">
                <h2>Admin Dashboard</h2>
                <p>Blood Donation Management Overview</p>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card bg-blood">
                        <div class="stat-icon">🩸</div>
                        <div class="stat-number"><?= number_format($totalUnits, 1) ?></div>
                        <div class="small mt-1 opacity-75">Units Collected</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-teal">
                        <div class="stat-icon"><i class="bi bi-droplet-half text-white"></i></div>
                        <div class="stat-number"><?= $totalDonations ?></div>
                        <div class="small mt-1 opacity-75">Total Donations</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-navy">
                        <div class="stat-icon"><i class="bi bi-people text-white"></i></div>
                        <div class="stat-number"><?= $totalDonors ?></div>
                        <div class="small mt-1 opacity-75">Registered Donors</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card bg-amber">
                        <div class="stat-icon"><i class="bi bi-hourglass-split text-white"></i></div>
                        <div class="stat-number"><?= $pending ?></div>
                        <div class="small mt-1 opacity-75">Pending Approval</div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <!-- Recent Donations -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-clock-history me-2 text-danger"></i>Recent Donations</span>
                            <a href="donations.php" class="btn btn-sm btn-outline-blood">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Donor</th>
                                        <th>Blood Type</th>
                                        <th>Units</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recent)): ?>
                                        <tr><td colspan="5" class="text-center text-muted py-3">No donations yet</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($recent as $r): ?>
                                        <tr>
                                            <td><?= sanitize($r['donor_name']) ?></td>
                                            <td><span class="blood-badge"><?= $r['blood_type'] ?></span></td>
                                            <td><?= $r['units'] ?> u</td>
                                            <td><?= date('M d, Y', strtotime($r['donation_date'])) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $r['status'] ?>">
                                                    <?= ucfirst($r['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Blood Type Summary -->
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-bar-chart me-2 text-danger"></i>Blood by Type (Approved)
                        </div>
                        <div class="card-body">
                            <?php
                            $allTypes = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
                            $typeMap = [];
                            foreach ($bloodStats as $bs) $typeMap[$bs['blood_type']] = $bs['total'];
                            $maxVal = max(array_values($typeMap) ?: [1]);
                            foreach ($allTypes as $bt):
                                $val = $typeMap[$bt] ?? 0;
                                $pct = $maxVal > 0 ? ($val / $maxVal * 100) : 0;
                            ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="blood-badge me-2"><?= $bt ?></span>
                                    <span class="text-muted"><?= $val ?> units</span>
                                </div>
                                <div class="progress" style="height:6px">
                                    <div class="progress-bar bg-danger" style="width:<?= $pct ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
