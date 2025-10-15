<?php
require_once 'includes/db_config.php';
require_once 'includes/auth.php';
require_login();

$page = $_GET['page'] ?? 'dashboard';

require_once 'includes/head.php';
require_once 'includes/navigation.php';

// stats for dashboard
$totalRooms = intval($conn->query("SELECT COUNT(*) AS c FROM rooms")->fetch_assoc()['c']);
$availableRooms = intval($conn->query("SELECT COUNT(*) AS c FROM rooms WHERE status='available'")->fetch_assoc()['c']);
$occupiedRooms = intval($conn->query("SELECT COUNT(*) AS c FROM rooms WHERE status='occupied'")->fetch_assoc()['c']);
$maintenanceRooms = intval($conn->query("SELECT COUNT(*) AS c FROM rooms WHERE status='maintenance'")->fetch_assoc()['c']);
$occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
?>

<div class="hotel-name text-center mb-20">
    <h1>Luxe X chy Hotel</h1>
</div>

<!-- dashboard -->
<div class="section <?= $page === 'dashboard' ? 'active' : '' ?>">
    <div class="section-header"><h2><i class="fas fa-chart-pie"></i> Dashboard Overview</h2></div>
    <div class="section-content">
        <div class="stats-grid">
            <div class="stat-card"><div class="icon"><i class="fas fa-building"></i></div><div class="number"><?= $totalRooms ?></div><div class="label">Total Rooms</div></div>
            <div class="stat-card"><div class="icon"><i class="fas fa-check-circle"></i></div><div class="number"><?= $availableRooms ?></div><div class="label">Available</div></div>
            <div class="stat-card"><div class="icon"><i class="fas fa-user-check"></i></div><div class="number"><?= $occupiedRooms ?></div><div class="label">Occupied</div></div>
            <div class="stat-card"><div class="icon"><i class="fas fa-tools"></i></div><div class="number"><?= $maintenanceRooms ?></div><div class="label">Maintenance</div></div>
        </div>
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header"><i class="fas fa-dollar-sign"></i><h3>Revenue Analytics</h3></div>
                <p>Occupancy Rate: <strong><?= $occupancyRate ?>%</strong></p>
            </div>
        </div>
    </div>
</div>

<!-- additional sections -->
<div class="section <?= $page === 'rooms' ? 'active' : '' ?>">
    <h2>Rooms Section (Coming Soon)</h2>
</div>

<div class="section <?= $page === 'bookings' ? 'active' : '' ?>">
    <h2>Bookings Section (Coming Soon)</h2>
</div>

<div class="section <?= $page === 'guests' ? 'active' : '' ?>">
    <h2>Guests Section (Coming Soon)</h2>
</div>

</div>
</body>
</html>
<?php $conn->close(); ?>
