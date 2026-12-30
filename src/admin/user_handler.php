<?php
require_once '../../config/db.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
require_admin();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($action === 'delete' && $id > 0 && $id !== (int)$_SESSION['user_id']) {
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/users.php', 'success', 'User removed.');
}
if ($action === 'toggle_role' && $id > 0 && $id !== (int)$_SESSION['user_id']) {
    $role = sanitize_input($_POST['role'] ?? 'user');
    mysqli_query($conn, "UPDATE users SET role='$role' WHERE id=$id");
    redirect_with_msg('/smart_fitness/public/admin/users.php', 'success', 'User role updated.');
}
redirect_with_msg('/smart_fitness/public/admin/users.php', 'error', 'Invalid action.');
?>
