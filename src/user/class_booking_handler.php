<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$class_id = (int)($_POST['class_id'] ?? 0);

if ($action === 'book' && $class_id > 0) {
    // Check capacity
    $c_q = mysqli_query($conn, "SELECT capacity, status FROM gym_classes WHERE id=$class_id");
    $class = mysqli_fetch_assoc($c_q);
    if (!$class || $class['status'] !== 'scheduled') {
        redirect_with_msg('/smart_fitness/public/user/classes.php', 'error', 'This class is unavailable.');
    }
    $cnt_q = mysqli_query($conn, "SELECT COUNT(*) AS booked FROM class_bookings WHERE class_id=$class_id AND booking_status='booked'");
    $booked_cnt = (int)mysqli_fetch_assoc($cnt_q)['booked'];

    if ($booked_cnt >= (int)$class['capacity']) {
        redirect_with_msg('/smart_fitness/public/user/classes.php', 'error', 'Sorry, this class is already full.');
    }

    $sql = "INSERT INTO class_bookings (user_id, class_id, booking_status) VALUES ($user_id, $class_id, 'booked')
            ON DUPLICATE KEY UPDATE booking_status='booked', booked_at=CURRENT_TIMESTAMP";
    if (mysqli_query($conn, $sql)) {
        redirect_with_msg('/smart_fitness/public/user/classes.php', 'success', 'Class booked successfully!');
    }
}

if ($action === 'cancel' && $class_id > 0) {
    mysqli_query($conn, "UPDATE class_bookings SET booking_status='cancelled' WHERE user_id=$user_id AND class_id=$class_id");
    redirect_with_msg('/smart_fitness/public/user/classes.php', 'success', 'Booking cancelled.');
}
redirect_with_msg('/smart_fitness/public/user/classes.php', 'error', 'Invalid action.');
?>
