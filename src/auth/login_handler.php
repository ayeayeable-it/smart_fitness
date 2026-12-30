<?php
session_start();
require_once '../../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /smart_fitness/public/auth/login.php");
    exit;
}

$email = sanitize_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($conn, "SELECT id, full_name, password_hash, role FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: /smart_fitness/public/admin/dashboard.php");
    } else {
        header("Location: /smart_fitness/public/user/dashboard.php");
    }
    exit;
} else {
    redirect_with_msg('/smart_fitness/public/auth/login.php', 'error', 'Invalid email or password.');
}
?>
