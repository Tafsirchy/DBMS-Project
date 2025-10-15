<?php
//authentication needed
require_once 'auth.php'; 
require_login();

$page = $page ?? 'dashboard';
?>

<div class="nav">
    <a href="index.php?page=dashboard" class="nav-btn <?= $page === 'dashboard' ? 'active' : '' ?>" style ="color: #000000">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>

    <a href="rooms.php?page=rooms" class="nav-btn <?= $page === 'rooms' ? 'active' : '' ?>" style ="color: #000000">
        <i class="fas fa-bed"></i> Rooms
    </a>

    <a href="bookings.php?page=bookings" class="nav-btn <?= $page === 'bookings' ? 'active' : '' ?>" style ="color: #000000">
        <i class="fas fa-calendar-check"></i> Bookings
    </a>

    <?php if (is_admin()): ?>
        <a href="guests.php?page=guests" class="nav-btn <?= $page === 'guests' ? 'active' : '' ?>" style ="color: #000000">
            <i class="fas fa-users"></i> Guests
        </a>

        <a href="reports.php?page=reports" class="nav-btn <?= $page === 'reports' ? 'active' : '' ?>" style ="color: #000000">
            <i class="fas fa-chart-line"></i> Reports
        </a>
    <?php endif; ?>

    <a href="logout.php" class="nav-btn" style ="color: #000000">
        <i class="fas fa-sign-out-alt" style ="color: #000000"></i> Logout (<?= htmlspecialchars($_SESSION['name'] ?? '') ?>)
    </a>
</div>
