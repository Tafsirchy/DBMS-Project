<?php
require_once 'includes/auth.php';
require_login('admin');
require_once 'includes/db_config.php';

$page = 'reports';
require_once 'includes/head.php';
require_once 'includes/navigation.php';
?>

<div class="section active">
    <div class="section-header"><h2><i class="fas fa-chart-line"></i> Reports & Analytics</h2></div>
    <div class="section-content">
        <p>Coming soon</p>
    </div>
</div>

</div>
</body>
</html>
<?php $conn->close(); ?>
