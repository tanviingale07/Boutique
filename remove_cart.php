<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

$id = $_GET['id'];

$conn->query("DELETE FROM cart WHERE id=$id");

header("Location: cart.php");
?>