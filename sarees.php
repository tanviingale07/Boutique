<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");
?>

<!DOCTYPE html>
<html>
<head>
<title>Designer sarees| Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{font-family:Poppins;background:#fffafc;margin:0}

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

.addBtn{background:#e91e63;}
.addBtn:hover{background:#c2185b;}

.buyBtn{background:green;}
.buyBtn:hover{background:darkgreen;}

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
Designer sarees
</h2>

<div class="gallery">

<?php

$sarees = [
["Kanchipuram Saree","images/saree1.jpg",2500],
["Banarasi Saree","images/saree2.jpg",3000],
["Chanderi Saree","images/saree3.jpg",2200],
["Mysore Silk Saree","images/saree4.jpg",2800],
["Paithani Saree","images/saree5.jpg",3500],
["Tant Saree","images/saree6.jpg",1800],
["Baluchari Saree","images/saree7.jpg",2600],
["Patola Saree","images/saree8.jpg",4000],
["Ikat Saree","images/saree9.jpg",2100],
["Nauvari Saree","images/saree10.jpg",2300],
["Partywear Saree","images/saree11.jpg",2700],
["Venkatagiri Saree","images/saree12.jpg",2400]
];

foreach($sarees as $item){
?>

<div class="card">

<img src="<?php echo $item[1]; ?>">

<h3><?php echo $item[0]; ?></h3>

<p class="price">₹<?php echo $item[2]; ?></p>

<button class="addBtn"
onclick='addToCart(<?php echo json_encode($item[0]); ?>,<?php echo $item[2]; ?>,<?php echo json_encode($item[1]); ?>)'>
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

$result = mysqli_query($conn,"SELECT * FROM products WHERE location='sarees' ORDER BY id ASC");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<button class="addBtn"
onclick='addToCart(<?php echo json_encode($row["name"]); ?>,<?php echo $row["price"]; ?>,<?php echo json_encode("images/".$row["image"]); ?>)'>
<i class="fas fa-cart-plus"></i> Add To Cart
</button>

<form action="order.php" method="POST">

<input type="hidden" name="product" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
<input type="hidden" name="image" value="images/<?php echo $row['image']; ?>">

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
cart.push({name:name,price:Number(price),qty:1,img:image});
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

<button type="submit" style="background:green;color:white;border:none;padding:5px 8px;border-radius:5px;font-size:12px;">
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