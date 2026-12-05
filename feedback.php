<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$showMessage = false;

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    if(!empty($name) && !empty($email) && !empty($message) && $rating != 0){

        $sql = "INSERT INTO feedback(name,email,message,rating) 
                VALUES('$name','$email','$message','$rating')";

        if($conn->query($sql)){
            $showMessage = true;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback | TANU 🤍 PANU</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff6fa;}

/* NAVBAR */
nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}
nav h1{color:white;}
nav a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:500;
}
nav a:hover{text-decoration:underline;}

.heading{
text-align:center;
margin:40px 0;
color:#e91e63;
font-size:30px;
}

.container{
max-width:450px;
margin:0 auto 60px;
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
text-align:center;
}

input,textarea{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ccc;
}

textarea{height:120px;}

button{
padding:12px;
width:100%;
border:none;
border-radius:20px;
background:#e91e63;
color:white;
cursor:pointer;
font-size:16px;
}
button:hover{background:#c2185b;}

/* ⭐ Rating Stars */
#rating-stars span{
font-size:30px;
cursor:pointer;
color:#ccc;
transition:0.3s;
}

#rating-stars span.active{
color:gold;
text-shadow:0 0 6px gold;
}

/* Success Message */
.success{
background:#e8f5e9;
color:green;
padding:10px;
border-radius:8px;
margin-top:15px;
}

footer{
background:#e91e63;
color:white;
text-align:center;
padding:15px;
}
</style>
</head>
<body>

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
</div>
</nav>

<div class="heading">Customer Feedback</div>

<div class="container">

<form method="POST" id="feedbackForm" onsubmit="return validateForm()">

<label style="color:#e91e63;font-weight:600;">Your Rating:</label>

<div id="rating-stars">
<span onclick="setRating(1)">★</span>
<span onclick="setRating(2)">★</span>
<span onclick="setRating(3)">★</span>
<span onclick="setRating(4)">★</span>
<span onclick="setRating(5)">★</span>
</div>

<input type="hidden" name="rating" id="rating" value="0">

<input type="text" name="name" id="name" placeholder="Your Name" required>
<input type="email" name="email" id="email" placeholder="Your Email" required>
<textarea name="message" id="message" placeholder="Your Feedback" required></textarea>

<button type="submit" name="submit">Submit Feedback</button>

<?php if($showMessage){ ?>
<div id="successMsg" class="success">
Feedback Submitted Successfully 💖
</div>
<?php } ?>

</form>
</div>

<footer>
© 2026 TANU 🤍 PANU Boutique
</footer>

<script>
function setRating(value){
document.getElementById("rating").value=value;

let stars=document.querySelectorAll("#rating-stars span");

stars.forEach((star,index)=>{
if(index<value){
star.classList.add("active");
}else{
star.classList.remove("active");
}
});
}

function validateForm(){
let rating=document.getElementById("rating").value;
if(rating==0){
alert("Please select rating!");
return false;
}
return true;
}

<?php if($showMessage){ ?>
let msg = document.getElementById("successMsg");

setTimeout(function(){
    msg.style.display = "none";
    document.getElementById("feedbackForm").reset();
    setRating(0);
},2000); // 2 seconds
<?php } ?>
</script>

</body>
</html>