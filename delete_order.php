<?php

$conn = new mysqli("localhost","root","","Fashion_fiesta");

$id = $_GET['id'];

$conn->query("DELETE FROM orders WHERE id=$id");

header("Location: admin_dashboard.php?section=orders");

?>