<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $log_date = sanitize_input($_POST['log_date'] ?? date('Y-m-d'));
    $weight_kg = !empty($_POST['weight_kg']) ? (float)$_POST['weight_kg'] : null;
    $minutes = (int)($_POST['workout_minutes'] ?? 0);
    $calories = (float)($_POST['calories_burned'] ?? 0);
    $notes = sanitize_input($_POST['notes'] ?? '');

    $stmt = mysqli_prepare($conn, "INSERT INTO progress_logs (user_id, log_date, weight_kg, workout_minutes, calories_burned, notes) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isdids", $user_id, $log_date, $weight_kg, $minutes, $calories, $notes);
    mysqli_stmt_execute($stmt);
    redirect_with_msg('/smart_fitness/public/user/progress.php', 'success', 'Progress log saved!');
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM progress_logs WHERE id=$id AND user_id=$user_id");
    redirect_with_msg('/smart_fitness/public/user/progress.php', 'success', 'Log entry deleted.');
}
?>
