<?php
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost","root","","Fashion_fiesta");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* SAVE MESSAGE */
if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$message = mysqli_real_escape_string($conn,$_POST['message']);

mysqli_query($conn,"INSERT INTO contact_messages (name,email,message) 
VALUES ('$name','$email','$message')");

echo "success";
exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Contact | Fashion fiesta</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff6fa;}

nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}
nav h1{color:white;}
nav a{color:white;text-decoration:none;margin-left:20px;}

.heading{
text-align:center;
margin:40px 0;
color:#e91e63;
font-size:32px;
}

.container{
max-width:1000px;
margin:auto;
padding:0 40px;
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
}

.box{
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
}

input,textarea{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ccc;
}

button{
padding:10px 25px;
border:none;
border-radius:20px;
background:#e91e63;
color:white;
cursor:pointer;
}

.popup{
display:none;
margin-top:15px;
padding:15px;
background:#d4edda;
border-radius:10px;
text-align:center;
color:#155724;
}

.map{
margin-top:20px;
border-radius:15px;
overflow:hidden;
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

<nav>
<h1> Fashion fiesta</h1>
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
</div>
</nav>

<div class="heading">Contact Us</div>

<div class="container">

<div class="box">
<h3>Contact Info</h3>
<p><b>Address:</b> Rajarampuri, Kolhapur</p>
<p><b>Phone:</b> +91 9423978030</p>
<p><b>Email:</b>  Fashionfiesta@gmail.com</p>

<div class="map">
<iframe 
src="https://www.google.com/maps?q=Rajarampuri,Kolhapur&output=embed"
width="100%" height="250" style="border:0;" allowfullscreen="">
</iframe>
</div>

</div>

<div class="box">
<h3>Send Message</h3>

<form id="contactForm">
<input type="text" id="name" placeholder="Enter Name" required>
<input type="email" id="email" placeholder="Enter Email" required>
<textarea id="message" placeholder="Enter Message" required></textarea>
<button type="submit">Send</button>
</form>

<div class="popup" id="popup">✅ Message Sent Successfully!</div>
</div>

</div>

<footer>© <?php echo date("Y"); ?> Fashion fiesta</footer>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
e.preventDefault();

let name = document.getElementById("name").value;
let email = document.getElementById("email").value;
let message = document.getElementById("message").value;

fetch("contact.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`name=${name}&email=${email}&message=${message}`
})
.then(res=>res.text())
.then(data=>{
document.getElementById("popup").style.display="block";
setTimeout(()=>{
document.getElementById("popup").style.display="none";
document.getElementById("contactForm").reset();
},2000);
});
});
</script>

</body>
</html>