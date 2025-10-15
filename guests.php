<?php
require_once 'includes/auth.php';
require_login('admin'); // only admin allowed
require_once 'includes/db_config.php';

$page = 'guests';
require_once 'includes/head.php';
require_once 'includes/navigation.php';
?>

<div class="section active">
    <div class="section-header"><h2><i class="fas fa-users"></i> Guest Management</h2></div>
    <div class="section-content">
        <div class="card">
            <div class="card-header"><i class="fas fa-address-book"></i><h3>Guest Directory</h3></div>
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Room</th><th>Check-in</th><th>Check-out</th></tr></thead>
                <tbody>
                <?php
                $guestList = $conn->query("SELECT b.*, r.number AS room_number FROM bookings b LEFT JOIN rooms r ON b.room_id=r.id ORDER BY b.id DESC");
                while($g = $guestList->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($g['guest_name']) ?></td>
                        <td><?= htmlspecialchars($g['guest_email']) ?></td>
                        <td><?= htmlspecialchars($g['guest_phone']) ?></td>
                        <td>Room <?= htmlspecialchars($g['room_number']) ?></td>
                        <td><?= htmlspecialchars($g['check_in']) ?></td>
                        <td><?= htmlspecialchars($g['check_out']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
</body>
</html>
<?php $conn->close(); ?>
