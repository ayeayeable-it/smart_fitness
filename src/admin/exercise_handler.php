<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $name = sanitize_input($_POST['name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? 'cardio');
    $difficulty = sanitize_input($_POST['difficulty'] ?? 'beginner');
    $target_goal = sanitize_input($_POST['target_goal'] ?? 'general_fitness');
    $calories = (float)($_POST['calories_per_min'] ?? 5.0);
    $desc = sanitize_input($_POST['description'] ?? '');

    $stmt = mysqli_prepare($conn, "INSERT INTO exercises (name, category, difficulty, target_goal, calories_per_min, description) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssds", $name, $category, $difficulty, $target_goal, $calories, $desc);
    mysqli_stmt_execute($stmt);
    redirect_with_msg('/smart_fitness/public/admin/exercises.php', 'success', 'Exercise added to library.');
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM exercises WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/exercises.php', 'success', 'Exercise deleted.');
}
?>
