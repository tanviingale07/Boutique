<?php
session_start();

/* Admin session remove */
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);

/* Destroy session */
session_unset();
session_destroy();

/* Delete session cookie */
setcookie(session_name(), '', time() - 3600, '/');

/* Redirect to admin login page */
header("Location: admin_login.php");
exit;
?>