<?php
require_once 'includes/auth.php';
require_login(); // both admin & user allowed
require_once 'includes/db_config.php';

$message = "";
$message_type = "success";

// add booking
if (isset($_POST['add_booking'])) {
    $guestName = post('guest_name');
    $email     = post('guest_email');
    $phone     = post('guest_phone');
    $roomId    = post('room_id');
    $checkIn   = post('check_in');
    $checkOut  = post('check_out');
    $guests    = post('guests');

    if ($guestName === null || $email === null || $phone === null || $roomId === null || $checkIn === null || $checkOut === null || $guests === null) {
        $message = "Please fill in all booking fields.";
        $message_type = "error";
    } 
    elseif (strtotime($checkIn) === false || strtotime($checkOut) === false) {
        $message = "Invalid check-in or check-out date.";
        $message_type = "error";
    } 
    elseif (strtotime($checkIn) >= strtotime($checkOut)) {
        $message = "Check-out date must be after check-in date!";
        $message_type = "error";
    } 
    elseif (!ctype_digit(strval($roomId)) || !ctype_digit(strval($guests))) {
        $message = "Room and number of guests must be numeric.";
        $message_type = "error";
    } 
    else {
        $roomId = intval($roomId);
        $guests = intval($guests);
        $status = 'confirmed';
        // attach user id if available (null for admin created bookings)
        $userId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

        $stmt = $conn->prepare("INSERT INTO bookings 
            (user_id, guest_name, guest_email, guest_phone, room_id, check_in, check_out, guests, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            if ($userId === null) {
                // user_id as NULL by using a separate statement
                $stmt = $conn->prepare("INSERT INTO bookings 
                    (user_id, guest_name, guest_email, guest_phone, room_id, check_in, check_out, guests, status) 
                    VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssissis", $guestName, $email, $phone, $roomId, $checkIn, $checkOut, $guests, $status);
            } 
            else {
                $stmt->bind_param("isssissis", $userId, $guestName, $email, $phone, $roomId, $checkIn, $checkOut, $guests, $status);
            }

            if ($stmt->execute()) {
                $insertId = $conn->insert_id;
                $today = date("Y-m-d");
                if ($checkIn === $today) {
                    $conn->query("UPDATE rooms SET status='occupied' WHERE id=" . intval($roomId));
                    $conn->query("UPDATE bookings SET status='active' WHERE id=" . intval($insertId));
                }
                $message = "Booking created successfully!";
                $message_type = "success";
            } 
            else {
                $message = "Error creating booking: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        } 
        else {
            $message = "Database error: " . $conn->error;
            $message_type = "error";
        }
    }
}

$page = 'bookings';
require_once 'includes/head.php';
require_once 'includes/navigation.php';
?>

<?php if ($message): ?>
<div class="alert <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="section active">
    <div class="section-header"><h2><i class="fas fa-calendar-check"></i> Booking Management</h2></div>
    <div class="section-content">
        <div class="card card-bookings">
            <div class="card-header"><i class="fas fa-user-plus"></i><h3>New Reservation</h3></div>
            <form method="POST">
                <input type="hidden" name="add_booking" value="1">
                <div class="form-group">
                    <label for="guest_name">Guest Name</label>
                    <input type="text" id="guest_name" name="guest_name" required>
                </div>
                <div class="form-group">
                    <label for="guest_email">Email</label>
                    <input type="email" id="guest_email" name="guest_email" required>
                </div>
                <div class="form-group">
                    <label for="guest_phone">Phone</label>
                    <input type="tel" id="guest_phone" name="guest_phone">
                </div>
                <div class="form-group">
                    <label for="check_in">Check-in Date</label>
                    <input type="date" id="check_in" name="check_in" required>
                </div>
                <div class="form-group">
                    <label for="check_out">Check-out Date</label>
                    <input type="date" id="check_out" name="check_out" required>
                </div>
                <div class="form-group">
                    <label for="guests">Number of Guests</label>
                    <input type="number" id="guests" name="guests" min="1" required>
                </div>
                <div class="form-group">
                    <label for="room_id">Select Room</label>
                    <select  id="room_id" name="room_id" required>
                        <option value="">Select a Room</option>
                        <?php
                            $availableRooms = $conn->query("SELECT id, number FROM rooms WHERE status = 'available' ORDER BY number ASC");
                            if ($availableRooms->num_rows > 0) {
                                while($room = $availableRooms->fetch_assoc()) {
                                    echo "<option value='" . htmlspecialchars($room['id']) . "'>Room " . htmlspecialchars($room['number']) . "</option>";
                                }
                            } 
                            else {
                                echo "<option value='' disabled>No rooms available</option>";
                            }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn"><i class="fas fa-calendar-plus"></i> Create Booking</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-list-alt"></i><h3>Active Reservations</h3></div>
            <table class="table">
                <thead><tr><th>ID</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead>
                <tbody>
                <?php
                // Admin can see all bookings and regular users can see only their own bookings
                if (is_admin()) {
                    $stmt = $conn->prepare("SELECT b.*, r.number AS room_number FROM bookings b LEFT JOIN rooms r ON b.room_id=r.id ORDER BY b.id DESC");
                } 
                else {
                    // ensure user_id exists in session
                    $userId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
                    $stmt = $conn->prepare("SELECT b.*, r.number AS room_number FROM bookings b LEFT JOIN rooms r ON b.room_id=r.id WHERE b.user_id = ? ORDER BY b.id DESC");
                    $stmt->bind_param("i", $userId);
                }

                if ($stmt) {
                    $stmt->execute();
                    $bookingRows = $stmt->get_result();
                    while ($b = $bookingRows->fetch_assoc()):
                ?>
                    <tr>
                        <td>#<?= htmlspecialchars($b['id']) ?></td>
                        <td><?= htmlspecialchars($b['guest_name']) ?></td>
                        <td>Room <?= htmlspecialchars($b['room_number']) ?></td>
                        <td><?= htmlspecialchars($b['check_in']) ?></td>
                        <td><?= htmlspecialchars($b['check_out']) ?></td>
                        <td><?= htmlspecialchars($b['status']) ?></td>
                    </tr>
                    <?php
                    endwhile;
                    $stmt->close();
                } 
                else {
                    echo "<tr><td colspan='6'>Error fetching bookings.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
</body>
</html>
<?php $conn->close(); ?>
