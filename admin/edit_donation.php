<?php
require_once '../includes/config.php';
requireAdmin();

$db = getDB();
$errors = [];
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if (!$id) {
    header('Location: donations.php');
    exit();
}

// Fetch record — Prepared Statement
$stmt = $db->prepare("SELECT * FROM donations WHERE id = ?");
$stmt->execute([$id]);
$donation = $stmt->fetch();

if (!$donation) {
    setFlash('danger', 'Donation record not found.');
    header('Location: donations.php');
    exit();
}

$values = $donation;

// Get donors
$donors = $db->query("SELECT id, full_name, email FROM users WHERE role='donor' ORDER BY full_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_id      = (int)($_POST['donor_id'] ?? 0);
    $blood_type    = $_POST['blood_type'] ?? '';
    $units         = $_POST['units'] ?? '';
    $donation_date = $_POST['donation_date'] ?? '';
    $hospital      = trim($_POST['hospital'] ?? '');
    $notes         = trim($_POST['notes'] ?? '');
    $status        = $_POST['status'] ?? 'pending';

    // Validation
    if (!$donor_id)                           $errors[] = 'Please select a donor.';
    if (empty($blood_type))                   $errors[] = 'Blood type is required.';
    if (!is_numeric($units) || (float)$units <= 0) $errors[] = 'Units must be a positive number.';
    elseif ((float)$units > 10)               $errors[] = 'Units cannot exceed 10.';
    if (empty($donation_date))                $errors[] = 'Donation date is required.';
    if (empty($hospital))                     $errors[] = 'Hospital is required.';

    $values = compact('donor_id','blood_type','units','donation_date','hospital','notes','status') + ['id' => $id];

    if (empty($errors)) {
        $dstmt = $db->prepare("SELECT full_name FROM users WHERE id = ?");
        $dstmt->execute([$donor_id]);
        $dn = $dstmt->fetchColumn();

        // UPDATE — Prepared Statement
        $upd = $db->prepare("UPDATE donations SET donor_id=?, donor_name=?, blood_type=?, units=?, donation_date=?, hospital=?, status=?, notes=? WHERE id=?");
        $upd->execute([$donor_id, $dn, $blood_type, (float)$units, $donation_date, $hospital, $status, $notes, $id]);

        setFlash('success', 'Donation record updated!');
        header('Location: donations.php');
        exit();
    }
}

$pageTitle = 'Edit Donation';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>
        <div class="col-md-10 main-content">
            <div class="page-header">
                <h2>Edit Donation #<?= $id ?></h2>
                <p>Modify donation record details</p>
            </div>

            <div class="card" style="max-width:680px">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2 text-danger"></i>Edit Record
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger flash-alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Donor <span class="text-danger">*</span></label>
                                <select name="donor_id" class="form-select" required>
                                    <option value="">-- Select Donor --</option>
                                    <?php foreach ($donors as $d): ?>
                                        <option value="<?= $d['id'] ?>" <?= $values['donor_id']==$d['id']?'selected':'' ?>>
                                            <?= sanitize($d['full_name']) ?> (<?= sanitize($d['email']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Blood Type <span class="text-danger">*</span></label>
                                <select name="blood_type" class="form-select" required>
                                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                                        <option value="<?= $bt ?>" <?= $values['blood_type']===$bt?'selected':'' ?>><?= $bt ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Units <span class="text-danger">*</span></label>
                                <input type="number" name="units" class="form-control" step="0.5" min="0.5" max="10"
                                    value="<?= sanitize($values['units']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Donation Date <span class="text-danger">*</span></label>
                                <input type="date" name="donation_date" class="form-control"
                                    value="<?= sanitize($values['donation_date']) ?>" max="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending"  <?= $values['status']==='pending'?'selected':'' ?>>Pending</option>
                                    <option value="approved" <?= $values['status']==='approved'?'selected':'' ?>>Approved</option>
                                    <option value="rejected" <?= $values['status']==='rejected'?'selected':'' ?>>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Hospital <span class="text-danger">*</span></label>
                                <input type="text" name="hospital" class="form-control"
                                    value="<?= sanitize($values['hospital']) ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="3"><?= sanitize($values['notes'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-12 d-flex gap-2">
                                <button type="submit" class="btn btn-blood">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>
                                <a href="donations.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
