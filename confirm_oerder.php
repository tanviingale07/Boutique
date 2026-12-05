<?php

$conn = new mysqli("localhost","root","","Fashion_fiesta");

$id = $_GET['id'];

$conn->query("UPDATE orders SET status='Delivered' WHERE id=$id");

header("Location: admin_dashboard.php?section=orders");

?>