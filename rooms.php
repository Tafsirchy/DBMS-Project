<?php
require_once 'includes/auth.php';
require_login(); // must be logged in
require_once 'includes/db_config.php';

$message = "";
$message_type = "success";

// add/update auto fill
$editMode = false;
$editRoom = [
    'id' => '',
    'number' => '',
    'type' => '',
    'price' => '',
    'status' => 'available',
    'capacity' => ''
];

// load room info
if (is_admin() && isset($_POST['edit_room'])) {
    $roomId = intval($_POST['room_id']);
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id=?");
    $stmt->bind_param("i", $roomId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $editRoom = $result->fetch_assoc();
        $editMode = true;
    }
    $stmt->close();
}

// add room by admin
if (is_admin() && isset($_POST['add_room'])) {
    $number = post('room_number');
    $type = post('room_type');
    $price = post('price');
    $status = post('status') ?: 'available';
    $capacity = post('capacity');

    if ($number === null || $type === null || $price === null || $capacity === null) {
        $message = "Please fill in all required room fields.";
        $message_type = "error";
    } 
    elseif (!is_numeric($price) || floatval($price) < 0) {
        $message = "Price must be a non-negative number.";
        $message_type = "error";
    } 
    elseif (!ctype_digit(strval($capacity)) || intval($capacity) < 1) {
        $message = "Capacity must be a positive integer.";
        $message_type = "error";
    } 
    else {
        $price = floatval($price);
        $capacity = intval($capacity);
        $stmt = $conn->prepare("INSERT INTO rooms (number, type, price, status, capacity) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssdsi", $number, $type, $price, $status, $capacity);
            if ($stmt->execute()) {
                $message = "Room added successfully!";
                $message_type = "success";
            } 
            else {
                $message = "Error adding room: " . $stmt->error;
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


// update room by admin
if (is_admin() && isset($_POST['update_room'])) {
    $roomId   = intval($_POST['room_id']);
    $number   = post('room_number');
    $type     = post('room_type');
    $price    = post('price');
    $status   = post('status') ?: 'available';
    $capacity = post('capacity');

    if ($number === null || $type === null || $price === null || $capacity === null) {
        $message = "Please fill in all required fields.";
        $message_type = "error";
    } 
    else {
        $price = floatval($price);
        $capacity = intval($capacity);
        $stmt = $conn->prepare("UPDATE rooms SET number=?, type=?, price=?, status=?, capacity=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("ssdsii", $number, $type, $price, $status, $capacity, $roomId);
            if ($stmt->execute()) {
                $message = "Room updated successfully!";
                $message_type = "success";
                $editMode = false; // reset edit mode
            } 
            else {
                $message = "Error updating room: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        }
    }
}


// delete room by admin
if (is_admin() && isset($_POST['delete_room'])) {
    $roomId = intval($_POST['room_id']);
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $roomId);
        if ($stmt->execute()) {
            $message = "Room deleted successfully!";
        } 
        else {
            $message = "Error deleting room: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
}

$page = 'rooms';
require_once 'includes/head.php';
require_once 'includes/navigation.php';
?>

<?php if ($message): ?>
<div class="alert <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="section active">
    <div class="section-header"><h2><i class="fas fa-bed"></i> Room Management</h2></div>
    <div class="section-content">

        <?php if (is_admin()): ?>
        <!-- add/update room (admin) -->
        <div class="card card-room">
            <div class="card-header">
                <i class="fas <?= $editMode ? 'fa-edit' : 'fa-plus-circle' ?>"></i>
                <h3><?= $editMode ? 'Update Room' : 'Add New Room' ?></h3>
            </div>
            <form method="POST">
                <?php if ($editMode): ?>
                    <input type="hidden" name="update_room" value="1">
                    <input type="hidden" name="room_id" value="<?= htmlspecialchars($editRoom['id']) ?>">
                <?php else: ?>
                    <input type="hidden" name="add_room" value="1">
                <?php endif; ?>

                <div class="form-group">
                    <label for="room_number">Room Number</label>
                    <input type="text" id="room_number" name="room_number" value="<?= htmlspecialchars($editRoom['number']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="room_type">Room Type</label>
                    <input type="text" id="room_type" name="room_type" value="<?= htmlspecialchars($editRoom['type']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="price">Price (per night)</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($editRoom['price']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="capacity">Capacity</label>
                    <input type="number" id="capacity" name="capacity" min="1" value="<?= htmlspecialchars($editRoom['capacity']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="available" <?= $editRoom['status']=='available'?'selected':'' ?>>Available</option>
                        <option value="occupied" <?= $editRoom['status']=='occupied'?'selected':'' ?>>Occupied</option>
                        <option value="maintenance" <?= $editRoom['status']=='maintenance'?'selected':'' ?>>Maintenance</option>
                    </select>
                </div>
                <button type="submit" class="btn">
                    <i class="fas <?= $editMode ? 'fa-save' : 'fa-plus' ?>"></i>
                    <?= $editMode ? 'Update Room' : 'Add Room' ?>
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- room (visible to all) -->
        <div class="card">
            <div class="card-header"><i class="fas fa-list"></i><h3>Room Portfolio</h3></div>
            <div class="grid">
            <?php
            $roomCards = $conn->query("SELECT * FROM rooms ORDER BY id ASC");
            while ($room = $roomCards->fetch_assoc()):
                $statusClass = $room['status'] === 'available' ? 'status-available' : ($room['status'] === 'occupied' ? 'status-occupied' : 'status-maintenance');
            ?>
                <div class="room-card">
                    <div class="room-image"><i class="fas fa-bed"></i></div>
                    <div class="room-details">
                        <div class="room-header">
                            <div class="room-number">Room <?= htmlspecialchars($room['number']) ?></div>
                            <div class="room-status <?= $statusClass ?>"><?= htmlspecialchars($room['status']) ?></div>
                        </div>
                        <p><strong>Type:</strong> <?= htmlspecialchars($room['type']) ?></p>
                        <p><strong>Capacity:</strong> <?= htmlspecialchars($room['capacity']) ?> guests</p>
                        <div class="room-price">$<?= htmlspecialchars($room['price']) ?>/night</div>
                        
                        <?php if (is_admin()): ?>
                        <div class="room-actions">
                            <!-- edit by admin -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="edit_room" value="1">
                                <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                <button type="submit" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</button>
                            </form>
                            <!-- delete by admin -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="delete_room" value="1">
                                <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this room?')"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        </div>

    </div> 
</div> 

</body>
</html>
