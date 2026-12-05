<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "Fashion_fiesta");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home | Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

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

/* Navbar */
nav{
    background:#e91e63;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

nav h1{
    color:white;
    font-weight:600;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:16px;
}

nav a:hover{
    opacity:0.8;
}

/* Hero Section */
.hero{
    height:70vh;
    position:relative;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
    overflow:hidden;
}

.hero video{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-1;
}

.hero::after{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    z-index:-1;
}

.hero h2{
    font-size:40px;
}

/* Heading */
.heading{
    text-align:center;
    margin:50px 0 30px;
    color:#e91e63;
    font-size:32px;
    font-weight:600;
}

/* Featured Grid */
.grid{
    padding:0 40px 60px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:15px;
    box-shadow:0 8px 18px rgba(0,0,0,0.1);
    overflow:hidden;
    text-align:center;
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

.card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.card h3{
    margin:15px 0;
}

/* Footer */
footer{
    background:#e91e63;
    color:white;
    text-align:center;
    padding:20px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav>
<h1>Fashion Fiesta</h1>
<div>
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
</nav>

<!-- Hero Section -->
<div class="hero">
    <video autoplay muted loop playsinline>
        <source src="images/bq.mp4" type="video/mp4">
    </video>
    <h2>Welcome to Fashion Fiesta Boutique</h2>
</div>

<!-- Featured Section -->
<div class="heading">Featured Collection</div>

<div class="grid">

<div class="card">
<img src="images/kurti.jpg" alt="Designer Kurti">
<h3>Designer Kurti</h3>
</div>

<div class="card">
<img src="images/gown.jpg" alt="Party Gown">
<h3>Party Gown</h3>
</div>

<div class="card">
<img src="images/lehanga.jpg" alt="Bridal Lehenga">
<h3>Bridal Lehenga</h3>
</div>

<div class="card">
<img src="images/western.jpg" alt="Western Dress">
<h3>Western Dress</h3>
</div>

</div>

<!-- Footer -->
<footer>
© 2026 Fashion Fiesta Boutique <br>
📍 Kolhapur
</footer>

</body>
</html>