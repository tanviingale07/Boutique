<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dresses | Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:Poppins;
background:#fffafc;
margin:0;
}

nav{
background:#e91e63;
padding:15px 40px;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
}

nav a{
color:white;
text-decoration:none;
font-weight:600
}

.cart{
cursor:pointer;
position:relative;
font-size:20px;
}

.cart span{
background:white;
color:#e91e63;
padding:2px 8px;
border-radius:50%;
font-size:12px;
position:absolute;
top:-8px;
right:-10px;
}

.gallery{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
padding:40px;
}

.card{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
text-align:center;
}

.card img{
width:100%;
height:220px;
object-fit:cover;
border-radius:15px;
}

.price{
color:#e91e63;
font-weight:600;
margin:8px 0;
}

button{
border:none;
padding:8px 15px;
border-radius:8px;
cursor:pointer;
margin:4px;
color:white;
}

.addBtn{
background:#e91e63;
}

.addBtn:hover{
background:#c2185b;
}

.buyBtn{
background:green;
}

.buyBtn:hover{
background:darkgreen;
}

#cartBox{
display:none;
position:fixed;
top:80px;
right:20px;
width:340px;
background:white;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
padding:15px;
border-radius:15px;
max-height:400px;
overflow:auto;
}

</style>
</head>

<body>

<nav>

<a href="collection.php">← Back to Collection</a>

<div class="cart" onclick="toggleCart()">
<i class="fas fa-shopping-cart"></i>
<span id="cartCount">0</span>
</div>

</nav>

<h2 style="text-align:center;color:#e91e63;margin-top:30px;">
Dresses Collection
</h2>

<div class="gallery">

<?php

$dresses = [

["Floral Maxi Dress","images/dresses1.jpg",1999],
["Party Gown","images/dresses2.jpg",3499],
["Casual Midi Dress","images/dresses3.jpg",1599],
["Bodycon Dress","images/dresses4.jpg",2299],
["Anarkali Dress","images/dresses5.jpg",2899],
["A-Line Dress","images/dresses6.jpg",1799],
["Off Shoulder Dress","images/dresses7.jpg",2499],
["Printed Summer Dress","images/dresses8.jpg",1399],
["Evening Gown","images/dresses9.jpg",3999],
["Kurti Style Dress","images/dresses10.jpg",1699],
["Western One Piece","images/dresses11.jpg",2099],
["Indo-Western Dress","images/dresses12.jpg",2599]

];

foreach($dresses as $item){

?>

<div class="card">

<img src="<?php echo $item[1]; ?>">

<h3><?php echo $item[0]; ?></h3>

<p class="price">₹<?php echo $item[2]; ?></p>

<button class="addBtn"
onclick="addToCart('<?php echo $item[0]; ?>','<?php echo $item[2]; ?>','<?php echo $item[1]; ?>')">
<i class="fas fa-cart-plus"></i> Add To Cart
</button>

<form action="order.php" method="POST">

<input type="hidden" name="product" value="<?php echo $item[0]; ?>">
<input type="hidden" name="price" value="<?php echo $item[2]; ?>">
<input type="hidden" name="image" value="<?php echo $item[1]; ?>">

<button type="submit" class="buyBtn">Buy Now</button>

</form>

</div>

<?php } ?>


<?php

/* Admin dashboard dresses */

$result = mysqli_query($conn,"SELECT * FROM products WHERE location='dresses' ORDER BY id ASC");

while($row = mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<button class="addBtn"
onclick="addToCart('<?php echo $row['name']; ?>','<?php echo $row['price']; ?>','images/<?php echo $row['image']; ?>')">
<i class="fas fa-cart-plus"></i> Add To Cart
</button>

<form action="order.php" method="POST">

<input type="hidden" name="product" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="hidden" name="image" value="<?php echo $row['image']; ?>">

<button type="submit" class="buyBtn">Buy Now</button>

</form>

</div>

<?php } ?>

</div>


<div id="cartBox">

<h3 style="color:#e91e63;">My Cart</h3>

<div id="cartItems"></div>

<hr>

<h4>Total: ₹<span id="cartTotal">0</span></h4>

<button onclick="clearCart()" style="width:100%;background:#555;">
Clear Cart
</button>

</div>


<script>

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(name,price,image){

let existing = cart.find(item => item.name === name);

if(existing){
existing.qty++;
}else{
cart.push({name:name,price:parseInt(price),qty:1,img:image});
}

localStorage.setItem("cart",JSON.stringify(cart));
updateCartUI();

}

function updateCartUI(){

let total=0,totalQty=0,html="";

cart.forEach((item,index)=>{

total+=item.price*item.qty;
totalQty+=item.qty;

html+=`

<div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">

<img src="${item.img}" style="width:50px;height:50px;border-radius:8px;object-fit:cover;">

<div style="flex:1;">
<b>${item.name}</b><br>
₹${item.price} x ${item.qty}
</div>

<form action="order.php" method="POST">

<input type="hidden" name="product" value="${item.name}">
<input type="hidden" name="price" value="${item.price}">
<input type="hidden" name="image" value="${item.img}">

<button type="submit"
style="background:green;color:white;border:none;padding:5px 8px;border-radius:5px;font-size:12px;">
Buy
</button>

</form>

<button onclick="removeItem(${index})"
style="background:none;border:none;color:red;font-size:18px;cursor:pointer;">
<i class="fas fa-trash"></i>
</button>

</div>

`;

});

document.getElementById("cartItems").innerHTML=html;
document.getElementById("cartTotal").innerText=total;
document.getElementById("cartCount").innerText=totalQty;

}

function removeItem(i){

cart.splice(i,1);
localStorage.setItem("cart",JSON.stringify(cart));
updateCartUI();

}

function clearCart(){

cart=[];
localStorage.setItem("cart",JSON.stringify(cart));
updateCartUI();
document.getElementById("cartBox").style.display="none";

}

function toggleCart(){

let box=document.getElementById("cartBox");
box.style.display=box.style.display==="block"?"none":"block";

}

updateCartUI();

</script>

</body>
</html>