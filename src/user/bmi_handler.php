<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_login();

$user_id = (int)$_SESSION['user_id'];
$height_cm = (float)($_POST['height_cm'] ?? 0);
$weight_kg = (float)($_POST['weight_kg'] ?? 0);


if ($height_cm < 50 || $height_cm > 300 || $weight_kg < 10 || $weight_kg > 500) {
    redirect_with_msg('/smart_fitness/public/user/bmi_ai.php', 'error', 'Please enter height in cm (50–300) and weight in kg (10–500).');
}


$res = calculate_bmi($height_cm, $weight_kg);
$bmi = $res['bmi'];
$category = $res['category'];

$stmt = mysqli_prepare($conn, "INSERT INTO bmi_records (user_id, height_cm, weight_kg, bmi_value, category) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iddds", $user_id, $height_cm, $weight_kg, $bmi, $category);
mysqli_stmt_execute($stmt);

// Keep user profile height/weight in sync
$u_stmt = mysqli_prepare($conn, "UPDATE users SET height_cm=?, weight_kg=? WHERE id=?");
mysqli_stmt_bind_param($u_stmt, "ddi", $height_cm, $weight_kg, $user_id);
mysqli_stmt_execute($u_stmt);

redirect_with_msg('/smart_fitness/public/user/bmi_ai.php', 'success', "BMI calculated: {$bmi} ({$category}). AI recommendations updated!");
?>
