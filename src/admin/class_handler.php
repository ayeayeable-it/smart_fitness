<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $title = sanitize_input($_POST['title'] ?? '');
    $trainer_id = (int)($_POST['trainer_id'] ?? 0);
    $schedule = sanitize_input($_POST['schedule_datetime'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 20);
    $desc = sanitize_input($_POST['description'] ?? '');

    $stmt = mysqli_prepare($conn, "INSERT INTO gym_classes (title, trainer_id, schedule_datetime, capacity, description, status) VALUES (?, ?, ?, ?, ?, 'scheduled')");
    mysqli_stmt_bind_param($stmt, "sisis", $title, $trainer_id, $schedule, $capacity, $desc);
    mysqli_stmt_execute($stmt);
    redirect_with_msg('/smart_fitness/public/admin/classes.php', 'success', 'Gym class scheduled.');
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM gym_classes WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/classes.php', 'success', 'Gym class removed.');
}

if ($action === 'status' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $status = sanitize_input($_POST['status'] ?? 'scheduled');
    mysqli_query($conn, "UPDATE gym_classes SET status='$status' WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/classes.php', 'success', 'Class status updated.');
}
?>
