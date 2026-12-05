<!DOCTYPE html>
<html>
<head>
<title>About | Fashion Fiesta</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#fff6fa;
color:#333;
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
font-weight:600;
}

nav a{
color:white;
text-decoration:none;
margin-left:20px;
}

.about-section{
padding:80px 20px;
text-align:center;
background:#fff;
}

.about-section h2{
font-size:40px;
color:#e91e63;
margin-bottom:25px;
}

.about-section p{
max-width:900px;
margin:auto;
font-size:18px;
line-height:1.8;
}

.features{
background:#ffe6f1;
padding:70px 20px;
text-align:center;
}

.features h3{
font-size:32px;
color:#e91e63;
margin-bottom:40px;
}

.features-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
max-width:1100px;
margin:auto;
}

.feature-box{
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
transition:0.3s;
}

.feature-box:hover{
transform:translateY(-6px);
}

.feature-box h4{
color:#e91e63;
margin-bottom:10px;
font-size:20px;
}

footer{
background:#e91e63;
color:white;
text-align:center;
padding:15px;
margin-top:40px;
}

@media(max-width:768px){
nav{
flex-direction:column;
}
}
</style>
</head>

<body>

<nav>
<h1>Fashion Fiesta </h1>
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

<!-- ABOUT SECTION -->
<div class="about-section">
<h2>About Fashion Fiesta 💖</h2>
<p>
Fashion Fiesta is more than just a boutique — it is a celebration of style, confidence, and elegance. 
We bring you carefully curated collections that beautifully blend traditional charm with modern trends. 
Our goal is to make every woman feel confident, graceful, and special for every occasion. 
With premium fabrics, detailed stitching, and affordable pricing, Fashion Fiesta ensures that fashion is not just worn — it is experienced with love and passion.
</p>
</div>

<!-- FEATURES SECTION -->
<div class="features">
<h3>Why People Love Fashion Fiesta 💖</h3>

<div class="features-grid">

<div class="feature-box">
<h4>Exclusive Trend Collections</h4>
<p>We introduce fresh and stylish designs regularly so you always stay ahead in fashion.</p>
</div>

<div class="feature-box">
<h4>Premium Quality Materials</h4>
<p>Our outfits are made using high-quality fabrics with perfect finishing and comfort.</p>
</div>

<div class="feature-box">
<h4>Affordable Luxury</h4>
<p>Enjoy premium and elegant styles at prices that perfectly fit your budget.</p>
</div>

<div class="feature-box">
<h4>Customer Happiness First</h4>
<p>Your satisfaction is our priority. We provide friendly service and trusted quality every time.</p>
</div>

</div>
</div>

<footer>
© <?php echo date("Y"); ?> Fashion Fiesta Boutique
</footer>

</body>
</html>