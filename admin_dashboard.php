<?php
session_start();
include("db.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: login.php");
exit();
}

/* CATEGORY DELETE */

if(isset($_GET['delete_category'])){
$id=$_GET['delete_category'];
mysqli_query($conn,"DELETE FROM categories WHERE id='$id'");
header("Location: admin_dashboard.php?section=categories");
exit();
}

/* PRODUCT DELETE */

if(isset($_GET['delete_product'])){
$id=$_GET['delete_product'];
mysqli_query($conn,"DELETE FROM products WHERE id='$id'");
header("Location: admin_dashboard.php?section=products");
exit();
}

/* ORDER DELIVER */

if(isset($_GET['deliver'])){
$id=$_GET['deliver'];
mysqli_query($conn,"UPDATE orders SET status='Delivered' WHERE id='$id'");
header("Location: admin_dashboard.php?section=orders");
exit();
}

$section = isset($_GET['section']) ? $_GET['section'] : "dashboard";
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
display:flex;
background:#fce4ec;
}

.sidebar{
width:240px;
background:linear-gradient(180deg,#e91e63,#ad1457);
color:white;
min-height:100vh;
padding:20px;
}

.sidebar h2{
margin-bottom:25px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:10px;
margin:8px 0;
border-radius:8px;
}

.sidebar a:hover{
background:white;
color:#e91e63;
}

.content{
flex:1;
padding:30px;
}

.cards{
display:flex;
gap:20px;
margin-top:20px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
width:200px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
}

table{
width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;
}

table th,table td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

.btn{
padding:6px 12px;
border:none;
border-radius:20px;
cursor:pointer;
color:white;
text-decoration:none;
}

.delete{
background:red;
}

.add{
background:#e91e63;
}

.edit{
background:#4caf50;
}

input,select{
padding:6px;
margin:5px;
}

img{
border-radius:8px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Admin Panel </h2>

<a href="?section=dashboard">Dashboard</a>
<a href="?section=categories">Categories</a>
<a href="?section=products">Products</a>
<a href="?section=orders">Orders</a>
<a href="?section=users">Users</a>
<a href="?section=feedback">Feedback</a>
<a href="logout.php">Logout</a>

</div>

<div class="content">

<?php

/* DASHBOARD */

if($section=="dashboard"){

$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"));
$product=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM products"));
$order=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM orders"));
$feedback=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM feedback"));

echo "<h2>Welcome</h2>";
echo "<p>Manage your Boutique from here 💖</p>";

echo "<div class='cards'>

<div class='card'>
<h3>Total Users</h3>
<p>".$user['total']."</p>
</div>

<div class='card'>
<h3>Total Products</h3>
<p>".$product['total']."</p>
</div>

<div class='card'>
<h3>Total Orders</h3>
<p>".$order['total']."</p>
</div>

<div class='card'>
<h3>Total Feedback</h3>
<p>".$feedback['total']."</p>
</div>

</div>";

}


/* CATEGORIES */

if($section=="categories"){

echo "<h2>Categories</h2>";

$result=mysqli_query($conn,"SELECT * FROM categories");

echo "<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>
<td>{$row['id']}</td>
<td>{$row['category_name']}</td>
<td>
<a href='?section=categories&delete_category={$row['id']}' class='btn delete'>Delete</a>
</td>
</tr>";

}

echo "</table>";

}


/* PRODUCTS */

if($section=="products"){

echo "<h2>Add Product</h2>";
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name" required>

<input type="number" name="price" placeholder="Price" required>

<input type="number" name="quantity" placeholder="Quantity" required>

<select name="category" required>

<option value="">Select Category</option>

<?php
$cat=mysqli_query($conn,"SELECT * FROM categories");

while($c=mysqli_fetch_assoc($cat)){
echo "<option value='{$c['id']}'>{$c['category_name']}</option>";
}
?>

</select>

<select name="location" required>

<option value="">Select Page</option>
<option value="sarees">Sarees</option>
<option value="dresses">Dresses</option>
<option value="jewellery">Jewellery</option>
<option value="footwear">Footwear</option>
<option value="handbags">Handbags</option>
<option value="sunglasses">Sunglasses</option>
<option value="watches">Watches</option>
<option value="makeup">Makeup Kit</option>
<option value="hair accessories">Hair Accessories</option>
<option value="nail_art">Nail Art</option>

</select>

<input type="file" name="image" required>

<button type="submit" name="add_product" class="btn add">Add</button>

</form>

<?php

if(isset($_POST['add_product'])){

$name=$_POST['name'];
$price=$_POST['price'];
$quantity=$_POST['quantity'];
$category=$_POST['category'];
$location=$_POST['location'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

if(!is_dir("images")){
mkdir("images");
}

move_uploaded_file($tmp,"images/".$image);

mysqli_query($conn,"INSERT INTO products(name,price,quantity,category_id,location,image)
VALUES('$name','$price','$quantity','$category','$location','$image')");

echo "<script>alert('Product Added');window.location='admin_dashboard.php?section=products';</script>";

}

$query="SELECT products.*, categories.category_name
FROM products
LEFT JOIN categories
ON products.category_id = categories.id";

$result=mysqli_query($conn,$query);

echo "<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Category</th>
<th>Location</th>
<th>Image</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>

<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['price']}</td>
<td>{$row['quantity']}</td>
<td>{$row['category_name']}</td>
<td>{$row['location']}</td>

<td>
<img src='images/{$row['image']}' width='50'>
</td>

<td>
<a href='?section=products&delete_product={$row['id']}' class='btn delete'>Delete</a>
</td>

</tr>";

}

echo "</table>";

}


/* ORDERS */

if($section=="orders"){

echo "<h2>Orders</h2>";

$result=mysqli_query($conn,"SELECT * FROM orders");

echo "<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Product</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>

<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['product_name']}</td>
<td>{$row['price']}</td>
<td>{$row['status']}</td>

<td>";

if($row['status']=="Pending"){
echo "<a href='?section=orders&deliver={$row['id']}' class='btn edit'>Deliver</a>";
}else{
echo "Completed";
}

echo "</td></tr>";

}

echo "</table>";

}


/* USERS */

if($section=="users"){

echo "<h2>Users</h2>";

$result=mysqli_query($conn,"SELECT * FROM users");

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


/* FEEDBACK */

if($section=="feedback"){

echo "<h2>Feedback</h2>";

$result=mysqli_query($conn,"SELECT * FROM feedback");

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

?>

</div>

</body>
</html>