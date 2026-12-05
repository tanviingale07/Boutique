<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

$id = $_GET['id'];

$query = "SELECT products.*, categories.category_name
FROM products
JOIN categories ON products.category_id = categories.id
WHERE products.id = $id";

$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Details</title>

<style>
body{
font-family:Poppins;
background:#fff6fa;
}

.container{
width:80%;
margin:50px auto;
display:flex;
gap:40px;
}

img{
width:400px;
border-radius:10px;
}

.details{
padding:20px;
}

h1{
color:#e91e63;
}

.price{
font-size:22px;
margin:10px 0;
}

button{
padding:10px 20px;
background:#e91e63;
border:none;
color:white;
border-radius:20px;
cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="details">

<h1><?php echo $row['name']; ?></h1>

<p>Category: <?php echo $row['category_name']; ?></p>

<p class="price">Price: ₹<?php echo $row['price']; ?></p>

<p>Beautiful fashion product from Fashion Fiesta collection.</p>

<button>Add To Cart</button>

</div>

</div>

</body>
</html>