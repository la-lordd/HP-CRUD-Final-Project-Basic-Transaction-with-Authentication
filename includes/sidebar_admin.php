<?php
// includes/sidebar_admin.php
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar col-md-2 d-none d-md-block">
    <div class="sidebar-section">Main</div>
    <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section">Donations</div>
    <a href="<?= BASE_URL ?>admin/donations.php" class="nav-link <?= $current === 'donations.php' ? 'active' : '' ?>">
        <i class="bi bi-droplet-half"></i> All Donations
    </a>
    <a href="<?= BASE_URL ?>admin/add_donation.php" class="nav-link <?= $current === 'add_donation.php' ? 'active' : '' ?>">
        <i class="bi bi-plus-circle"></i> Add Record
    </a>
    <a href="<?= BASE_URL ?>admin/inventory.php" class="nav-link <?= $current === 'inventory.php' ? 'active' : '' ?>">
        <i class="bi bi-boxes"></i> Blood Inventory
    </a>

    <div class="sidebar-section">Users</div>
    <a href="<?= BASE_URL ?>admin/users.php" class="nav-link <?= $current === 'users.php' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Manage Users
    </a>

    <div class="sidebar-section">Account</div>
    <a href="<?= BASE_URL ?>logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>
