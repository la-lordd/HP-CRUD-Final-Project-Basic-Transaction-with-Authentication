<?php
require_once '../includes/config.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];
$errors = [];
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if (!$id) { header('Location: my_donations.php'); exit(); }

// Fetch — only donor's own, only if pending
$stmt = $db->prepare("SELECT * FROM donations WHERE id = ? AND donor_id = ?");
$stmt->execute([$id, $uid]);
$donation = $stmt->fetch();

if (!$donation) {
    setFlash('danger', 'Record not found or cannot be edited.');
    header('Location: my_donations.php');
    exit();
}

if ($donation['status'] !== 'pending') {
    setFlash('warning', 'You can only edit pending donations.');
    header('Location: my_donations.php');
    exit();
}

$values = $donation;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_type    = $_POST['blood_type'] ?? '';
    $units         = $_POST['units'] ?? '';
    $donation_date = $_POST['donation_date'] ?? '';
    $hospital      = trim($_POST['hospital'] ?? '');
    $notes         = trim($_POST['notes'] ?? '');

    // Validation
    if (empty($blood_type))                     $errors[] = 'Blood type is required.';
    if (!is_numeric($units)||(float)$units<=0)  $errors[] = 'Units must be a positive number.';
    elseif ((float)$units > 10)                 $errors[] = 'Units cannot exceed 10.';
    if (empty($donation_date))                  $errors[] = 'Date is required.';
    if (empty($hospital))                       $errors[] = 'Hospital is required.';

    $values = array_merge($donation, compact('blood_type','units','donation_date','hospital','notes'));

    if (empty($errors)) {
        // UPDATE — Prepared Statement
        $upd = $db->prepare("UPDATE donations SET blood_type=?, units=?, donation_date=?, hospital=?, notes=? WHERE id=? AND donor_id=? AND status='pending'");
        $upd->execute([$blood_type, (float)$units, $donation_date, $hospital, $notes, $id, $uid]);

        setFlash('success', 'Donation updated successfully!');
        header('Location: my_donations.php');
        exit();
    }
}

$pageTitle = 'Edit Donation';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_donor.php'; ?>
        <div class="col-md-10 main-content">
            <div class="page-header">
                <h2>Edit Donation</h2>
                <p>Update your pending donation record</p>
            </div>

            <div class="card" style="max-width:620px">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2 text-danger"></i>Edit Record #<?= $id ?>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger flash-alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <div class="row g-3">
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
                            <div class="col-md-12">
                                <label class="form-label">Hospital <span class="text-danger">*</span></label>
                                <input type="text" name="hospital" class="form-control"
                                    value="<?= sanitize($values['hospital']) ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"><?= sanitize($values['notes'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-blood">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>
                                <a href="my_donations.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
