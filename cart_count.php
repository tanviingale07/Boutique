<?php
session_start();
$conn = new mysqli("localhost","root","","fashion_fiesta");

if(!isset($_SESSION['user_id'])){
    echo 0;
    exit;
}

$user = $_SESSION['user_id'];
$result = mysqli_query($conn,"SELECT SUM(qty) as totalQty FROM cart WHERE user_id='$user'");
$row = mysqli_fetch_assoc($result);
echo $row['totalQty'] ?? 0;
?>