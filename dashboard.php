<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$conn = new mysqli("localhost","root","","fashion_fiesta");

$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$feedback = $conn->query("SELECT COUNT(*) as total FROM feedback")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:Poppins;display:flex}
.sidebar{
width:220px;
background:#e91e63;
color:white;
height:100vh;
padding:20px;
}
.sidebar a{
display:block;
color:white;
text-decoration:none;
margin:15px 0;
}
.main{
flex:1;
padding:30px;
background:#fff5f9;
}
.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
display:inline-block;
width:200px;
margin:10px;
text-align:center;
}
h2{color:#e91e63}
</style>
</head>
<body>

<div class="sidebar">
<h2>Admin Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="manage_users.php">Users</a>
<a href="manage_products.php">Products</a>
<a href="manage_orders.php">Orders</a>
<a href="manage_feedback.php">Feedback</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Dashboard Overview</h2>

<div class="card">
<h3>Total Users</h3>
<p><?php echo $users; ?></p>
</div>

<div class="card">
<h3>Total Products</h3>
<p><?php echo $products; ?></p>
</div>

<div class="card">
<h3>Total Orders</h3>
<p><?php echo $orders; ?></p>
</div>

<div class="card">
<h3>Total Feedback</h3>
<p><?php echo $feedback; ?></p>
</div>

</div>
</body>
</html>