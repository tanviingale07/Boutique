<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
header("Location: login.html");
exit();
}
?>

<h2>Welcome Admin <?php echo $_SESSION['user_name']; ?></h2>
<a href="logout.php">Logout</a>