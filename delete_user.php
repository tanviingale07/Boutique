<?php
session_start();
$conn = new mysqli("localhost","root","","fashion_fiesta");

$id = $_GET['id'];
$conn->query("DELETE FROM users WHERE id=$id");

header("Location: manage_users.php");
?>