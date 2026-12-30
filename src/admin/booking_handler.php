<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

if ($action === 'update_status' && $id > 0) {
    $status = $_POST['booking_status'] ?? 'booked';
    if (!in_array($status, ['booked', 'cancelled'], true)) {
        redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'error', 'Invalid booking status.');
    }

    // Check class capacity if changing status back to 'booked'
    if ($status === 'booked') {
        $info_q = mysqli_query($conn, "SELECT cb.class_id, cb.booking_status, gc.capacity
                                       FROM class_bookings cb
                                       JOIN gym_classes gc ON cb.class_id = gc.id
                                       WHERE cb.id = $id");
        $info = mysqli_fetch_assoc($info_q);
        if (!$info) {
            redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'error', 'Booking not found.');
        }
        if ($info['booking_status'] !== 'booked') {
            $class_id = (int)$info['class_id'];
            $cnt_q = mysqli_query($conn, "SELECT COUNT(*) AS booked FROM class_bookings WHERE class_id=$class_id AND booking_status='booked'");
            $booked_cnt = (int)mysqli_fetch_assoc($cnt_q)['booked'];
            if ($booked_cnt >= (int)$info['capacity']) {
                redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'error', 'Cannot re-activate: this class is already at full capacity.');
            }
        }
    }

    $stmt = mysqli_prepare($conn, "UPDATE class_bookings SET booking_status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    if (mysqli_stmt_execute($stmt)) {
        redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'success', 'Booking status updated.');
    }
    redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'error', 'Failed to update booking status.');
}

if ($action === 'delete' && $id > 0) {
    mysqli_query($conn, "DELETE FROM class_bookings WHERE id = $id");
    redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'success', 'Booking record deleted.');
}

redirect_with_msg('/smart_fitness/public/admin/bookings.php', 'error', 'Invalid action.');
?>
