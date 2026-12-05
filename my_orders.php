<?php
session_start();

/* DEMO USER */
$_SESSION['user_id']=1;
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders | Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{
background:#f2f2f2;
}

/* NAVBAR */

.navbar{

background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;

}

.logo{

color:white;
font-size:28px;
font-weight:600;

}

.menu a{

color:white;
text-decoration:none;
margin-left:20px;
font-size:16px;

}

/* PAGE */

.container{

width:85%;
margin:auto;
margin-top:60px;

}

h2{

text-align:center;
margin-bottom:40px;

}

/* TABLE */

table{

width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 0 10px rgba(0,0,0,0.1);

}

th{

background:#e91e63;
color:white;
padding:14px;

}

td{

padding:14px;
text-align:center;
border-bottom:1px solid #eee;

}

tr:hover{

background:#fafafa;

}

/* FOOTER */

footer{

background:#e91e63;
color:white;
text-align:center;
padding:18px;
margin-top:80px;
font-size:16px;

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">Fashion Fiesta</div>

<div class="menu">

<a href="index.php">Home</a>
<a href="collection.php">Collection</a>
<a href="about.php">About</a>
<a href="blog.php">Blog</a>
<a href="contact.php">Contact</a>
<a href="login.php">Login</a>
<a href="feedback.php">Feedback</a>
<a href="cart.php">🛒 Cart</a>
<a href="my_orders.php">My order</a>

</div>

</div>


<!-- ORDERS -->

<div class="container">

<h2>My Orders</h2>

<table>

<tr>

<th>Order ID</th>
<th>Name</th>
<th>Phone</th>
<th>Address</th>
<th>Payment</th>
<th>Total</th>
<th>Date</th>

</tr>

<?php

$orders = [

[
"id"=>1,
"name"=>"Tanvi Ingale",
"phone"=>"9876543210",
"address"=>"kolhapur Maharashtra",
"payment"=>"COD",
"total"=>"1200",
"date"=>"2026-03-07"
],

[
"id"=>2,
"name"=>"pranali",
"phone"=>"9870087434",
"address"=>"pune Maharashtra",
"payment"=>"Online",
"total"=>"800",
"date"=>"2026-03-06"
]

];

foreach($orders as $order){

echo "<tr>

<td>{$order['id']}</td>
<td>{$order['name']}</td>
<td>{$order['phone']}</td>
<td>{$order['address']}</td>
<td>{$order['payment']}</td>
<td>₹{$order['total']}</td>
<td>{$order['date']}</td>

</tr>";

}

?>

</table>

</div>


<!-- FOOTER -->

<footer>

© 2026 Fashion Fiesta

</footer>

</body>
</html>