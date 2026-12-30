<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'update_profile') {
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : null;
    $gender = !empty($_POST['gender']) ? sanitize_input($_POST['gender']) : null;
    $height_cm = !empty($_POST['height_cm']) ? (float)$_POST['height_cm'] : null;
    $weight_kg = !empty($_POST['weight_kg']) ? (float)$_POST['weight_kg'] : null;

    $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, age=?, gender=?, height_cm=?, weight_kg=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sisddi", $full_name, $age, $gender, $height_cm, $weight_kg, $user_id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['full_name'] = $full_name;
        redirect_with_msg('/smart_fitness/public/user/profile.php', 'success', 'Profile updated successfully.');
    }
    redirect_with_msg('/smart_fitness/public/user/profile.php', 'error', 'Failed to update profile.');
}

if ($action === 'save_goal') {
    $goal_type = sanitize_input($_POST['goal_type'] ?? 'general_fitness');
    $target_weight = !empty($_POST['target_weight_kg']) ? (float)$_POST['target_weight_kg'] : null;
    $activity_level = sanitize_input($_POST['activity_level'] ?? 'moderate');

    // Pause previous active goals
    mysqli_query($conn, "UPDATE fitness_goals SET status='paused' WHERE user_id=$user_id AND status='active'");

    $stmt = mysqli_prepare($conn, "INSERT INTO fitness_goals (user_id, goal_type, target_weight_kg, activity_level, status) VALUES (?, ?, ?, ?, 'active')");
    mysqli_stmt_bind_param($stmt, "isds", $user_id, $goal_type, $target_weight, $activity_level);
    if (mysqli_stmt_execute($stmt)) {
        redirect_with_msg('/smart_fitness/public/user/profile.php', 'success', 'Fitness goal updated!');
    }
    redirect_with_msg('/smart_fitness/public/user/profile.php', 'error', 'Could not save fitness goal.');
}
?>
