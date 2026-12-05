<?php
session_start();

/* Testing sathi admin */
$_SESSION['role'] = "admin"; 

$file = "blogs.json";

/* JSON file create */
if(!file_exists($file)){
    file_put_contents($file, json_encode([]));
}

/* Add blog */
if(isset($_POST['add_blog']) && $_SESSION['role']=="admin"){

$title = $_POST['title'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$image);

$blogs = json_decode(file_get_contents($file), true);

$newBlog = [
    "title"=>$title,
    "description"=>$description,
    "image"=>$image
];

array_unshift($blogs,$newBlog);

file_put_contents($file,json_encode($blogs));
}

$blogs = json_decode(file_get_contents($file), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog | Fashion fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fff6fa;color:#333;}

nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}
nav h1{color:white;}
nav a{color:white;text-decoration:none;margin-left:20px;font-size:16px;}

.heading{text-align:center;margin:40px 0 20px;color:#e91e63;font-size:32px;}
.subtext{text-align:center;margin-bottom:40px;font-size:16px;}

.blog-container{
padding:0 40px 60px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.blog-card{
background:white;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
overflow:hidden;
transition:0.3s;
}

.blog-card:hover{transform:translateY(-6px);}

.blog-card img{
width:100%;
height:220px;
object-fit:cover;
}

.blog-card h3{
color:#e91e63;
margin:15px;
font-size:20px;
}

.blog-card p{
margin:0 15px 20px;
font-size:14px;
color:#555;
}

/* Admin Box */
.admin-box{
max-width:500px;
margin:30px auto;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,0.1);
}

.admin-box input,
.admin-box textarea{
width:100%;
padding:10px;
margin:8px 0;
border-radius:8px;
border:1px solid #ccc;
}

.admin-box button{
padding:10px 20px;
border:none;
background:#e91e63;
color:white;
border-radius:20px;
cursor:pointer;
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

<!-- Navbar -->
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

<!-- Heading -->
<div class="heading">Fashion Tips & Trends </div>
<div class="subtext">Stay updated with the latest styles, accessories, and outfit ideas!</div>

<!-- Default Static Cards (Same as tumcha) -->
<div class="blog-container">

<div class="blog-card">
<img src="images/fashion1.jpg" alt="">
<h3>Summer Outfit Ideas</h3>
<p>Stay stylish this summer with fresh pastel shades, light fabrics, and elegant silhouettes.</p>
</div>

<div class="blog-card">
<img src="images/fashion2.jpg" alt="">
<h3>Winter Trends</h3>
<p>Layer your outfits with cozy jackets, boots, and classy scarves to stay warm and stylish.</p>
</div>

<div class="blog-card">
<img src="images/fashion3.jpg" alt="">
<h3>Accessories Styling Tips</h3>
<p>Statement earrings, handbags, and belts can transform your simple outfit into a bold look.</p>
</div>

<div class="blog-card">
<img src="images/fashion4.jpg" alt="">
<h3>Perfect Color Combinations</h3>
<p>Learn how to mix soft pinks, beige, black, and pastels for a classy boutique style.</p>
</div>

<div class="blog-card">
<img src="images/fashion5.jpg" alt="">
<h3>Party Wear Glam</h3>
<p>Shine bright at every party with sequin dresses, bold makeup, and elegant heels.</p>
</div>

<div class="blog-card">
<img src="images/fashion6.jpg" alt="">
<h3>Ethnic Elegance</h3>
<p>Explore graceful sarees, lehengas, and traditional jewellery for festive occasions.</p>
</div>

<!-- Dynamic Blogs -->
<?php foreach($blogs as $blog){ ?>
<div class="blog-card">
<img src="uploads/<?php echo $blog['image']; ?>">
<h3><?php echo $blog['title']; ?></h3>
<p><?php echo $blog['description']; ?></p>
</div>
<?php } ?>

</div>

<footer>
©  Fashion fiesta
</footer>

</body>
</html>