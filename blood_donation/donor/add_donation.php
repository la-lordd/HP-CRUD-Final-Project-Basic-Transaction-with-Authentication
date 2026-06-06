<?php
require_once '../includes/config.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];
$errors = [];
$values = ['blood_type'=>'','units'=>'','donation_date'=>date('Y-m-d'),'hospital'=>'','notes'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_type    = $_POST['blood_type'] ?? '';
    $units         = $_POST['units'] ?? '';
    $donation_date = $_POST['donation_date'] ?? '';
    $hospital      = trim($_POST['hospital'] ?? '');
    $notes         = trim($_POST['notes'] ?? '');

    // Validation
    if (empty($blood_type))                     $errors[] = 'Blood type is required.';
    if (empty($units) || !is_numeric($units))   $errors[] = 'Units must be a valid number.';
    elseif ((float)$units <= 0)                 $errors[] = 'Units must be greater than zero.';
    elseif ((float)$units > 10)                 $errors[] = 'Units cannot exceed 10.';
    if (empty($donation_date))                  $errors[] = 'Donation date is required.';
    if (strtotime($donation_date) > time())     $errors[] = 'Donation date cannot be in the future.';
    if (empty($hospital))                       $errors[] = 'Hospital / blood bank name is required.';

    $values = compact('blood_type','units','donation_date','hospital','notes');

    if (empty($errors)) {
        $donor_name = $_SESSION['user_name'];

        // INSERT — Prepared Statement
        $stmt = $db->prepare("INSERT INTO donations (donor_id, donor_name, blood_type, units, donation_date, hospital, status, notes) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
        $stmt->execute([$uid, $donor_name, $blood_type, (float)$units, $donation_date, $hospital, $notes]);

        setFlash('success', 'Donation submitted! Awaiting admin approval. Thank you!');
        header('Location: my_donations.php');
        exit();
    }
}

$pageTitle = 'Donate Blood';
include '../includes/header.php';
?>

<?php include '../includes/navbar.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_donor.php'; ?>
        <div class="col-md-10 main-content">
            <div class="page-header">
                <h2>Log Blood Donation</h2>
                <p>Record your latest donation and save lives</p>
            </div>

            <div class="card" style="max-width:620px">
                <div class="card-header">
                    <i class="bi bi-droplet-fill me-2 text-danger"></i>New Donation Entry
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger flash-alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-light border mb-3 small">
                        <i class="bi bi-info-circle me-2 text-danger"></i>
                        Your donation will be reviewed by an admin. Typically approved within 24 hours.
                    </div>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Blood Type <span class="text-danger">*</span></label>
                                <select name="blood_type" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                                        <option value="<?= $bt ?>" <?= $values['blood_type']===$bt?'selected':'' ?>><?= $bt ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Units (bags) <span class="text-danger">*</span></label>
                                <input type="number" name="units" class="form-control" step="0.5" min="0.5" max="10"
                                    value="<?= sanitize($values['units']) ?>" placeholder="e.g. 1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Donation Date <span class="text-danger">*</span></label>
                                <input type="date" name="donation_date" class="form-control"
                                    value="<?= sanitize($values['donation_date']) ?>" max="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Hospital / Blood Bank <span class="text-danger">*</span></label>
                                <input type="text" name="hospital" class="form-control"
                                    value="<?= sanitize($values['hospital']) ?>" placeholder="e.g. Davao Medical Center" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Notes (optional)</label>
                                <textarea name="notes" class="form-control" rows="2"
                                    placeholder="Any additional info..."><?= sanitize($values['notes']) ?></textarea>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-blood">
                                    <i class="bi bi-heart-fill me-1"></i> Submit Donation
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
