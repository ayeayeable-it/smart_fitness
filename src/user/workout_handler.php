<?php
require_once '../../config/db.php';
require_once '../../config/ai_config.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create_plan') {
    $plan_name = sanitize_input($_POST['plan_name'] ?? 'My Workout Plan');
    $stmt = mysqli_prepare($conn, "INSERT INTO workout_plans (user_id, plan_name, is_ai_generated) VALUES (?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $plan_name);
    mysqli_stmt_execute($stmt);
    redirect_with_msg('/smart_fitness/public/user/workouts.php', 'success', 'Workout plan created.');
}

if ($action === 'generate_ai_plan') {
    // Get latest BMI & active goal
$bmi_q = mysqli_query($conn, "SELECT bmi_value, category, weight_kg FROM bmi_records WHERE user_id=$user_id ORDER BY recorded_at DESC LIMIT 1");
$bmi_row = mysqli_fetch_assoc($bmi_q);
$bmi_category = $bmi_row['category'] ?? 'Normal';
$bmi_value = (float)($bmi_row['bmi_value'] ?? 22.0);
$weight_kg = (float)($bmi_row['weight_kg'] ?? 65.0);




    $goal_q = mysqli_query($conn, "SELECT goal_type, activity_level FROM fitness_goals WHERE user_id=$user_id AND status='active' ORDER BY created_at DESC LIMIT 1");
    $goal_row = mysqli_fetch_assoc($goal_q);
    $goal_type = $goal_row['goal_type'] ?? 'general_fitness';
    $activity_level = $goal_row['activity_level'] ?? 'moderate';

  $exercises = get_ai_recommended_exercises($conn, $bmi_category, $goal_type, $activity_level, $bmi_value, $weight_kg);
    $plan_name = "AI " . format_goal_label($goal_type) . " Plan";

    $stmt = mysqli_prepare($conn, "INSERT INTO workout_plans (user_id, plan_name, is_ai_generated) VALUES (?, ?, 1)");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $plan_name);
    mysqli_stmt_execute($stmt);
    $plan_id = mysqli_insert_id($conn);

    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    foreach ($exercises as $idx => $ex) {
$sets = (int)($ex['ai_sets'] ?? 3);
$reps = (int)($ex['ai_reps'] ?? (($ex['category'] === 'strength') ? 12 : 1));
$dur  = (int)($ex['ai_duration'] ?? (($ex['category'] === 'cardio' || $ex['category'] === 'flexibility') ? 20 : 15));


        $day = $days[$idx % count($days)];
        $ex_id = (int)$ex['id'];
        mysqli_query($conn, "INSERT INTO workout_plan_items (plan_id, exercise_id, day_of_week, sets, reps, duration_min)
                             VALUES ($plan_id, $ex_id, '$day', $sets, $reps, $dur)");
    }
    redirect_with_msg('/smart_fitness/public/user/workouts.php', 'success', 'Personalized AI workout plan generated!');
}

if ($action === 'add_item') {
    $plan_id = (int)($_POST['plan_id'] ?? 0);
    $exercise_id = (int)($_POST['exercise_id'] ?? 0);
    $day = sanitize_input($_POST['day_of_week'] ?? 'Mon');
    $sets = (int)($_POST['sets'] ?? 3);
    $reps = (int)($_POST['reps'] ?? 12);
    $duration = (int)($_POST['duration_min'] ?? 15);

    // Ensure plan belongs to user
    $check = mysqli_query($conn, "SELECT id FROM workout_plans WHERE id=$plan_id AND user_id=$user_id");
    if (mysqli_num_rows($check) > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO workout_plan_items (plan_id, exercise_id, day_of_week, sets, reps, duration_min) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisiii", $plan_id, $exercise_id, $day, $sets, $reps, $duration);
        mysqli_stmt_execute($stmt);
        redirect_with_msg('/smart_fitness/public/user/workouts.php', 'success', 'Exercise added to plan.');
    }
}

if ($action === 'delete_plan' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM workout_plans WHERE id=$id AND user_id=$user_id");
    redirect_with_msg('/smart_fitness/public/user/workouts.php', 'success', 'Workout plan deleted.');
}

if ($action === 'delete_item' && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE wpi FROM workout_plan_items wpi
                         INNER JOIN workout_plans wp ON wpi.plan_id = wp.id
                         WHERE wpi.id=$item_id AND wp.user_id=$user_id");
    redirect_with_msg('/smart_fitness/public/user/workouts.php', 'success', 'Exercise removed from plan.');
}
?>
