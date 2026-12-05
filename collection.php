<?php

$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Collection | Fashion Fiesta</title>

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
}
nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:16px;
}

.heading{
    text-align:center;
    margin:50px 0 30px;
    color:#e91e63;
    font-size:34px;
    font-weight:600;
}

.card{
    background:white;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    overflow:hidden;
    text-align:center;
    transition:all 0.3s ease;
}

.card:hover{
    transform:translateY(-8px);
}

.card a:hover{
    background:#c2185b;
}
/* Filter Buttons */
.filter{
    text-align:center;
    margin-bottom:30px;
}
.filter button{
    padding:8px 18px;
    border:none;
    background:#e91e63;
    color:white;
    margin:5px;
    border-radius:20px;
    cursor:pointer;
}

/* Grid */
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
    margin:15px 0 5px;
}
.card p{
    font-size:14px;
    color:#555;
}
.card a{
    display:inline-block;
    margin:15px 0 20px;
    padding:8px 22px;
    background:#e91e63;
    color:white;
    text-decoration:none;
    border-radius:20px;
    font-size:14px;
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
<a href="my_orders.php">My Order</a>
</div>
</nav>

<!-- Heading -->
<div class="heading">Our Collection</div>

<!-- Collection Grid -->
<div class="grid">

<div class="card">
<img src="images/main saree.jpeg" alt="Designer Sarees">
<h3>Designer Sarees</h3>
<p>Elegant traditional wear</p>
<a href="sarees.php">Show More</a>
</div>

<div class="card">
<img src="images/main dress.jpeg" alt="Dresses">
<h3>Dresses</h3>
<p>Trendy modern outfits</p>
<a href="Dresses.php">Show More</a>
</div>

<div class="card">
<img src="images/main jewellery.jpeg" alt="Jewellery">
<h3>Jewellery</h3>
<p>Premium fashion jewellery</p>
<a href="jewellery.php">Show More</a>
</div>

<div class="card">
<img src="images/main footwear.jpeg" alt="Footwear">
<h3>Footwear</h3>
<p>Stylish & comfortable</p>
<a href="footwear.php">Show More</a>
</div>

<div class="card">
<img src="images/main handbag.jpg" alt="Handbags">
<h3>Handbags</h3>
<p>Luxury handbags</p>
<a href="handbags.php">Show More</a>
</div>

<div class="card">
<img src="images/main sunglasses.jpeg" alt="Sunglasses">
<h3>Sunglasses</h3>
<p>Fashion accessories</p>
<a href="sunglasses.php">Show More</a>
</div>

<div class="card">
<img src="images/main watch.jpg" alt="Watches">
<h3>Watches</h3>
<p>Stylish watches</p>
<a href="watches.php">Show More</a>
</div>

<div class="card">
<img src="images/main makeup kit.jpeg" alt="Makeup Kit">
<h3>Makeup Kit</h3>
<p>Wake up, makeup!</p>
<a href="makeup kit.php">Show More</a>
</div>

<div class="card">
<img src="images/main hair.jpg" alt="Hair Accessories">
<h3>Hair Accessories</h3>
<p>Your crown, your style</p>
<a href="hair accessories.php">Show More</a>
</div>

<div class="card">
<img src="images/nail art kit.jpeg" alt="Nail Art Kit">
<h3>Nail Art Kit</h3>
<p>Every nail tells a story</p>
<a href="nail_art.php">Show More</a>
</div>

</div>
<div class="grid">

<?php
$result = $conn->query("SELECT * FROM products");

if(!$result){
    die("Query Failed: " . $conn->error);
}


?>

</div>

<footer>
© 2026 Fashion Fiesta Boutique
</footer>

<script>
function filterSelection(category) {
    var cards = document.getElementsByClassName("card");
    for (var i = 0; i < cards.length; i++) {
        if (category == "all") {
            cards[i].style.display = "block";
        } else {
            if (cards[i].classList.contains(category)) {
                cards[i].style.display = "block";
            } else {
                cards[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>
