<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $name = sanitize_input($_POST['name'] ?? '');
    $spec = sanitize_input($_POST['specialization'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');

    $stmt = mysqli_prepare($conn, "INSERT INTO trainers (name, specialization, email, phone) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $spec, $email, $phone);
    mysqli_stmt_execute($stmt);
    redirect_with_msg('/smart_fitness/public/admin/trainers.php', 'success', 'Trainer added successfully.');
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM trainers WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/trainers.php', 'success', 'Trainer deleted.');
}
?>
