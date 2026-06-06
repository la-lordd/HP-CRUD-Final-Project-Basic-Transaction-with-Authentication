<?php
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

// Sync inventory from approved donations
$db->exec("
    UPDATE blood_inventory bi
    SET units_available = (
        SELECT COALESCE(SUM(units), 0)
        FROM donations
        WHERE blood_type = bi.blood_type AND status = 'approved'
    )
");

$inventory = $db->query("SELECT * FROM blood_inventory ORDER BY blood_type")->fetchAll();

$pageTitle = 'Blood Inventory';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>
        <div class="col-md-10 main-content">
            <div class="page-header">
                <h2>Blood Inventory</h2>
                <p>Live inventory synced from approved donations</p>
            </div>

            <div class="row g-3">
                <?php
                $colors = ['A+'=>'bg-blood','A-'=>'bg-teal','B+'=>'bg-navy','B-'=>'bg-amber',
                           'AB+'=>'bg-blood','AB-'=>'bg-teal','O+'=>'bg-navy','O-'=>'bg-amber'];
                foreach ($inventory as $inv):
                    $level = $inv['units_available'];
                    $status = $level < 2 ? 'Critical' : ($level < 5 ? 'Low' : 'Adequate');
                    $sc = ['Critical'=>'text-danger','Low'=>'text-warning','Adequate'=>'text-success'][$status];
                ?>
                <div class="col-md-3">
                    <div class="stat-card <?= $colors[$inv['blood_type']] ?? 'bg-blood' ?>">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div style="font-size:2.5rem;font-weight:700;font-family:'Playfair Display',serif">
                                    <?= $inv['blood_type'] ?>
                                </div>
                                <div class="stat-number"><?= number_format($inv['units_available'], 1) ?></div>
                                <div class="small opacity-75">units available</div>
                            </div>
                            <div class="text-end">
                                <div class="badge bg-white <?= $sc ?> mt-2"><?= $status ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="card mt-4">
                <div class="card-header"><i class="bi bi-table me-2 text-danger"></i>Inventory Summary</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Blood Type</th><th>Units Available</th><th>Status</th><th>Last Updated</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inventory as $inv):
                                $level = $inv['units_available'];
                                $status = $level < 2 ? 'Critical' : ($level < 5 ? 'Low' : 'Adequate');
                                $badge  = ['Critical'=>'bg-danger','Low'=>'bg-warning','Adequate'=>'bg-success'][$status];
                            ?>
                            <tr>
                                <td><span class="blood-badge fs-6"><?= $inv['blood_type'] ?></span></td>
                                <td><strong><?= number_format($inv['units_available'], 1) ?></strong> units</td>
                                <td><span class="badge <?= $badge ?>"><?= $status ?></span></td>
                                <td class="text-muted small"><?= date('M d, Y g:i A', strtotime($inv['last_updated'])) ?></td>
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
