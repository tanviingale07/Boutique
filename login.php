<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];

/* ===========================
   1️⃣ ADMIN LOGIN
=========================== */

if($email == "admin@gmail.com" && $password == "1234"){

$_SESSION['user_id'] = 0;
$_SESSION['user_name'] = "Admin";
$_SESSION['role'] = "admin";

header("Location: admin_dashboard.php");
exit();
}

/* ===========================
   2️⃣ USER LOGIN
=========================== */

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

$user = mysqli_fetch_assoc($result);

if(password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['role'] = "user";

header("Location: index.php");
exit();

}else{
$error = "❌ Wrong Password!";
}

}else{
$error = "❌ User Not Found!";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Fashion fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- ICON LIBRARY -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#fff6fa;
}

nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

nav h1{
color:white;
}

nav a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:500;
font-size:18px;
}

.heading{
text-align:center;
margin:40px 0;
color:#e91e63;
font-size:32px;
}

.login-container{
max-width:400px;
margin:0 auto 60px;
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
text-align:center;
}

.login-container h2{
color:#e91e63;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin:12px 0;
border-radius:8px;
border:1px solid #ccc;
font-size:14px;
}

.error{
color:red;
font-size:14px;
margin-bottom:10px;
}

.btn{
width:100%;
padding:10px;
margin-top:10px;
background:#e91e63;
border:none;
border-radius:20px;
color:white;
cursor:pointer;
font-size:15px;
transition:0.3s;
}

.btn:hover{
opacity:0.85;
}

footer{
background:#e91e63;
color:white;
text-align:center;
padding:15px;
margin-top:40px;
}

</style>
</head>

<body>

<!-- NAVBAR -->

<nav>

<h1>Fashion fiesta</h1>

<div>

<a href="index.php">Home</a>
<a href="collection.php">Collection</a>
<a href="about.php">About</a>
<a href="blog.php">Blog</a>
<a href="contact.php">Contact</a>
<a href="login.php">Login</a>
<a href="feedback.php">Feedback</a>
<a href="cart.php">🛒 Cart</a>
<a href="my_orders.php">My Order</a>

<?php
if(isset($_SESSION['user_id'])){
?>

<span style="color:white;margin-left:15px;">
<i class="fa-solid fa-user"></i> <?php echo $_SESSION['user_name']; ?>
</span>

<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>

<?php
}else{
?>

<a href="login.php"><i class="fa-solid fa-user"></i></a>

<?php } ?>

</div>

</nav>

<!-- HEADING -->

<div class="heading">
Login
</div>

<!-- LOGIN FORM -->

<div class="login-container">

<h2>Welcome Back</h2>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<button type="submit" name="login" class="btn">Login</button>

<p style="margin-top:15px;">
Don't have an account?
<a href="register.php" style="color:#e91e63;font-weight:600;">Register</a>
</p>

</form>

</div>

<footer>
© <?php echo date("Y"); ?> Fashion fiesta
</footer>

</body>
</html>