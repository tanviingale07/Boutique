<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed");
}

if(!isset($_POST['product']) || !isset($_POST['price'])){
    header("Location: sarees.php");
    exit();
}

$product = $_POST['product'];
$price = $_POST['price'];
$image = isset($_POST['image']) ? $_POST['image'] : "images/default.jpg";

/* BACK PAGE */
$back_page = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "index.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Order | Fashion Fiesta</title>

<style>

body{
font-family:Poppins;
background:#f8f2f5;
margin:0;
}

.back-btn{
position:absolute;
top:20px;
left:20px;
background:#e91e63;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
}

.form-container{
width:520px;
margin:60px auto;
padding:40px;
background:white;
border-radius:15px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#e91e63;
}

input,textarea,select{
width:100%;
padding:12px;
margin:8px 0 15px;
border:1px solid #ccc;
border-radius:8px;
}

.product-box{
background:#fff0f5;
padding:15px;
border-radius:10px;
margin-bottom:20px;
text-align:center;
}

.product-box img{
width:150px;
border-radius:10px;
}

button{
width:100%;
padding:12px;
background:#e91e63;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

</style>

<script>

function calculateTotal(){

let price = <?php echo $price; ?>;
let qty = document.getElementById("qty").value;

document.getElementById("total").value = price * qty;

}

/* UPI SHOW FUNCTION */

function showUpi(){

let payment = document.getElementById("payment_method").value;

if(payment == "UPI"){
document.getElementById("upi_box").style.display = "block";
}else{
document.getElementById("upi_box").style.display = "none";
}

}

</script>

</head>

<body>

<a class="back-btn" href="<?php echo $back_page; ?>">⬅ Back</a>

<div class="form-container">

<h2>Buy Now 🛍</h2>

<div class="product-box">
<img src="<?php echo $image; ?>">
<div><b><?php echo $product; ?></b></div>
<div>Price: ₹<?php echo $price; ?></div>
</div>

<form method="POST" action="save_order.php">

<input type="hidden" name="product" value="<?php echo $product; ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">

<input type="hidden" name="back_page" value="<?php echo $back_page; ?>">

<label>Quantity</label>
<input type="number" name="quantity" id="qty" value="1" min="1" onchange="calculateTotal()">

<label>Total Amount</label>
<input type="text" name="total" id="total" value="<?php echo $price; ?>" readonly>

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<textarea name="address" placeholder="Address" required></textarea>

<input type="text" name="pincode" placeholder="Pincode" required>

<select name="payment_method" id="payment_method" onchange="showUpi()" required>

<option value="">Select Payment</option>
<option value="UPI">UPI</option>
<option value="Cash On Delivery">Cash On Delivery</option>

</select>

<!-- UPI BOX -->

<div id="upi_box" style="display:none;">
<label>Enter UPI ID</label>
<input type="text" name="upi_id" placeholder="example@upi">
</div>

<button type="submit">Place Order</button>

</form>

</div>

</body>
</html>