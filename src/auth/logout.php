<?php
session_start();
session_unset();
session_destroy();
header("Location: /smart_fitness/public/auth/login.php");
exit;
?>
