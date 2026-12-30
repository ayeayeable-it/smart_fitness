<?php
session_start();
require_once '../../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /smart_fitness/public/auth/register.php");
    exit;
}

$full_name = sanitize_input($_POST['full_name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (empty($full_name) || empty($email) || strlen($password) < 6) {
    redirect_with_msg('/smart_fitness/public/auth/register.php', 'error', 'Please fill in all fields. Password must be at least 6 characters.');
}

if ($password !== $confirm) {
    redirect_with_msg('/smart_fitness/public/auth/register.php', 'error', 'Passwords do not match.');
}

$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    redirect_with_msg('/smart_fitness/public/auth/register.php', 'error', 'Email is already registered.');
}
mysqli_stmt_close($stmt);

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $hash);

if (mysqli_stmt_execute($stmt)) {
    redirect_with_msg('/smart_fitness/public/auth/login.php', 'success', 'Account created successfully! Please sign in.');
} else {
    redirect_with_msg('/smart_fitness/public/auth/register.php', 'error', 'Registration failed. Please try again.');
}
?>
