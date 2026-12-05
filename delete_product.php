<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");
$id=$_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: manage_products.php");
?>