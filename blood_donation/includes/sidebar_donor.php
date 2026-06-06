<?php
// includes/sidebar_donor.php
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar col-md-2 d-none d-md-block">
    <div class="sidebar-section">Main</div>
    <a href="<?= BASE_URL ?>donor/dashboard.php" class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> My Dashboard
    </a>

    <div class="sidebar-section">Donations</div>
    <a href="<?= BASE_URL ?>donor/my_donations.php" class="nav-link <?= $current === 'my_donations.php' ? 'active' : '' ?>">
        <i class="bi bi-droplet-half"></i> My Donations
    </a>
    <a href="<?= BASE_URL ?>donor/add_donation.php" class="nav-link <?= $current === 'add_donation.php' ? 'active' : '' ?>">
        <i class="bi bi-plus-circle"></i> Donate Blood
    </a>

    <div class="sidebar-section">Account</div>
    <a href="<?= BASE_URL ?>logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>
