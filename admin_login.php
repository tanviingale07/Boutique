<?php
session_start();
include("db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
header("Location: login.php");
exit();
}

/* =========================
   DELETE PRODUCT
========================= */
if(isset($_GET['delete_product'])){
$id = $_GET['delete_product'];
mysqli_query($conn,"DELETE FROM products WHERE id='$id'");
header("Location: admin_dashboard.php?section=products");
}

/* =========================
   ADD PRODUCT
========================= */
if(isset($_POST['add_product'])){
$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];

mysqli_query($conn,"INSERT INTO products(name,price,image)
VALUES('$name','$price','$image')");

header("Location: admin_dashboard.php?section=products");
}

$section = isset($_GET['section']) ? $_GET['section'] : "dashboard";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{display:flex;background:#fff6fa;}

.sidebar{
width:230px;
background:#e91e63;
min-height:100vh;
padding:20px;
color:white;
}

.sidebar h2{margin-bottom:30px;}

.sidebar a{
display:block;
color:white;
text-decoration:none;
margin:12px 0;
padding:8px;
border-radius:8px;
}

.sidebar a:hover{background:white;color:#e91e63;}

.content{
flex:1;
padding:30px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;
}

table th, table td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

.btn{
padding:6px 12px;
border:none;
border-radius:15px;
cursor:pointer;
}

.delete{background:red;color:white;}
.add{background:#e91e63;color:white;}

form input{
padding:8px;
margin:5px;
}
</style>
</head>

<body>

<div class="sidebar">
<h2>Admin</h2>
<a href="?section=dashboard">Dashboard</a>
<a href="?section=orders">Orders</a>
<a href="?section=messages">Contact Messages</a>
<a href="?section=feedback">Feedback</a>
<a href="?section=products">Products</a>
<a href="?section=users">Users</a>
<a href="logout.php">Logout</a>
</div>

<div class="content">

<?php
/* ================= DASHBOARD ================= */
if($section=="dashboard"){
echo "<h2>Welcome Admin</h2>";
}

/* ================= ORDERS ================= */
if($section=="orders"){
echo "<h2>All Orders</h2>";
$result = mysqli_query($conn,"SELECT * FROM orders");
echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Product</th>
<th>Price</th>
<th>Address</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['product_name']}</td>
<td>{$row['price']}</td>
<td>{$row['address']}</td>
</tr>";
}
echo "</table>";
}

/* ================= CONTACT ================= */
if($section=="messages"){
echo "<h2>Contact Messages</h2>";
$result = mysqli_query($conn,"SELECT * FROM contact_messages");
echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
<td>{$row['message']}</td>
</tr>";
}
echo "</table>";
}

/* ================= FEEDBACK ================= */
if($section=="feedback"){
echo "<h2>Customer Feedback</h2>";
$result = mysqli_query($conn,"SELECT * FROM feedback");
echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Feedback</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['feedback']}</td>
</tr>";
}
echo "</table>";
}

/* ================= PRODUCTS ================= */
if($section=="products"){
echo "<h2>Manage Products</h2>";

?>

<form method="POST">
<input type="text" name="name" placeholder="Product Name" required>
<input type="number" name="price" placeholder="Price" required>
<input type="text" name="image" placeholder="Image Path (images/saree.jpg)" required>
<button type="submit" name="add_product" class="btn add">Add Product</button>
</form>

<?php

$result = mysqli_query($conn,"SELECT * FROM products");

echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Image</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['price']}</td>
<td><img src='{$row['image']}' width='50'></td>
<td>
<a href='?section=products&delete_product={$row['id']}' 
class='btn delete'>Delete</a>
</td>
</tr>";
}
echo "</table>";
}

/* ================= USERS ================= */
if($section=="users"){
echo "<h2>Registered Users</h2>";
$result = mysqli_query($conn,"SELECT * FROM users");
echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
</tr>";
}
echo "</table>";
}
?>

</div>
</body>
</html>