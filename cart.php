<!DOCTYPE html>
<html>
<head>
<title>My Cart | Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#fff0f5;
}

/* ===== NAVBAR ===== */
nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

nav h2{
color:white;
font-size:24px;
font-weight:600;
}

nav div{
display:flex;
gap:20px;
align-items:center;
}

nav a{
text-decoration:none;
color:white;
font-size:15px;
font-weight:500;
transition:0.3s;
}

nav a:hover{
opacity:0.75;
}

/* ===== PAGE ===== */
.page{
max-width:900px;
margin:40px auto;
padding:0 20px;
}

h1{
color:#e91e63;
font-size:26px;
margin-bottom:25px;
}

/* ===== EMPTY ===== */
.empty-box{
text-align:center;
padding:80px 20px;
background:white;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.empty-box i{
font-size:60px;
color:#e91e63;
margin-bottom:15px;
}

.empty-box p{
color:#888;
margin:10px 0 25px;
font-size:16px;
}

.btn-shop{
display:inline-block;
padding:12px 30px;
background:#e91e63;
color:white;
border-radius:25px;
font-weight:600;
text-decoration:none;
transition:0.3s;
}

.btn-shop:hover{
background:#c2185b;
}

/* ===== CART ITEM ===== */
.cartItem{
display:flex;
align-items:center;
background:white;
padding:18px 20px;
margin-bottom:15px;
border-radius:15px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
gap:18px;
transition:0.2s;
}

.cartItem:hover{
box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

.cartItem img{
width:90px;
height:90px;
object-fit:cover;
border-radius:10px;
border:1px solid #f0e0e8;
}

.item-details{
flex:1;
}

.item-details h3{
color:#333;
font-size:16px;
margin-bottom:5px;
}

.item-price{
color:#e91e63;
font-weight:600;
font-size:15px;
margin-bottom:8px;
}

/* qty controls */
.qty-controls{
display:flex;
align-items:center;
gap:8px;
}

.qty-btn{
width:28px;
height:28px;
border:1.5px solid #e91e63;
background:white;
color:#e91e63;
border-radius:50%;
font-size:16px;
cursor:pointer;
display:flex;
align-items:center;
justify-content:center;
line-height:1;
transition:0.2s;
}

.qty-btn:hover{
background:#e91e63;
color:white;
}

.qty-num{
font-weight:600;
font-size:15px;
min-width:20px;
text-align:center;
}

.item-total{
font-weight:700;
font-size:16px;
color:#333;
min-width:80px;
text-align:right;
}

.remove-btn{
background:none;
border:none;
color:#ccc;
font-size:18px;
cursor:pointer;
transition:0.2s;
padding:5px;
}

.remove-btn:hover{
color:#e91e63;
}

/* ===== SUMMARY BOX ===== */
.summary{
background:white;
border-radius:15px;
padding:25px 25px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
margin-top:20px;
}

.summary-row{
display:flex;
justify-content:space-between;
font-size:15px;
color:#666;
margin-bottom:12px;
}

.summary-row.total{
font-size:18px;
font-weight:700;
color:#333;
border-top:1px solid #f0e0e8;
padding-top:14px;
margin-top:4px;
}

.btn-checkout{
display:block;
width:100%;
margin-top:20px;
padding:14px;
background:#e91e63;
color:white;
border:none;
border-radius:30px;
font-size:16px;
font-weight:700;
cursor:pointer;
letter-spacing:0.3px;
transition:0.3s;
}

.btn-checkout:hover{
background:#c2185b;
}

.btn-clear{
display:block;
width:100%;
margin-top:10px;
padding:11px;
background:white;
color:#999;
border:1.5px solid #ddd;
border-radius:30px;
font-size:14px;
cursor:pointer;
transition:0.3s;
}

.btn-clear:hover{
border-color:#e91e63;
color:#e91e63;
}

.secure{
text-align:center;
font-size:12px;
color:#bbb;
margin-top:12px;
}

footer{
background:#e91e63;
color:white;
text-align:center;
padding:15px;
margin-top:50px;
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <h2>Fashion Fiesta </h2>
  <div>
    <a href="index.php">Home</a>
    <a href="collection.php">Collection</a>
    <a href="about.php">About</a>
    <a href="blog.php">Blog</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login</a>
    <a href="feedback.php">Feedback</a>
    <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart <span id="navCount"></span></a>
    <a href="my_orders.php">My Orders</a>
  </div>
</nav>

<!-- PAGE -->
<div class="page">
  <h1><i class="fas fa-shopping-bag"></i> My Cart</h1>

  <!-- EMPTY STATE -->
  <div class="empty-box" id="emptyBox" style="display:none;">
    <i class="fas fa-shopping-cart"></i>
    <h2>Your cart is empty!</h2>
    <p>Looks like you haven't added anything yet.</p>
    <a href="collection.php" class="btn-shop">Continue Shopping</a>
  </div>

  <!-- CART ITEMS -->
  <div id="cartContainer"></div>

  <!-- SUMMARY -->
  <div class="summary" id="summaryBox" style="display:none;">
    <div class="summary-row"><span>Subtotal</span><span>₹<span id="subtotalAmt">0</span></span></div>
    <div class="summary-row"><span>Shipping</span><span id="shippingRow">₹50</span></div>
    <div class="summary-row total"><span>Grand Total</span><span>₹<span id="grandTotal">0</span></span></div>

    <button class="btn-checkout" onclick="goCheckout()">
      Proceed to Checkout &nbsp;<i class="fas fa-arrow-right"></i>
    </button>

    <button class="btn-clear" onclick="clearCart()">
      <i class="fas fa-trash"></i> Clear Cart
    </button>

    <div class="secure">🔒 Safe & Secure Checkout</div>
  </div>
</div>

<footer>© <?php echo date("Y"); ?> Fashion Fiesta Boutique</footer>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
const SHIPPING = 50;

function renderCart(){
  const container = document.getElementById("cartContainer");
  const emptyBox  = document.getElementById("emptyBox");
  const summaryBox= document.getElementById("summaryBox");

  if(cart.length === 0){
    container.innerHTML = "";
    emptyBox.style.display  = "block";
    summaryBox.style.display= "none";
    document.getElementById("navCount").innerText = "";
    return;
  }

  emptyBox.style.display   = "none";
  summaryBox.style.display = "block";

  let html = "";
  let subtotal = 0;
  let totalQty = 0;

  cart.forEach((item, i) => {
    const itemTotal = item.price * item.qty;
    subtotal  += itemTotal;
    totalQty  += item.qty;

    html += `
    <div class="cartItem">
      <img src="${item.img}" onerror="this.src='images/default.jpg'" alt="${item.name}">

      <div class="item-details">
        <h3>${item.name}</h3>
        <div class="item-price">₹${item.price.toLocaleString()}</div>
        <div class="qty-controls">
          <button class="qty-btn" onclick="changeQty(${i},-1)">−</button>
          <span class="qty-num">${item.qty}</span>
          <button class="qty-btn" onclick="changeQty(${i},1)">+</button>
        </div>
      </div>

      <div class="item-total">₹${itemTotal.toLocaleString()}</div>

      <button class="remove-btn" onclick="removeItem(${i})" title="Remove">
        <i class="fas fa-times"></i>
      </button>
    </div>`;
  });

  container.innerHTML = html;

  const grand = subtotal + SHIPPING;
  document.getElementById("subtotalAmt").innerText = subtotal.toLocaleString();
  document.getElementById("grandTotal").innerText  = grand.toLocaleString();
  document.getElementById("navCount").innerText    = totalQty > 0 ? `(${totalQty})` : "";
}

function changeQty(i, delta){
  cart[i].qty += delta;
  if(cart[i].qty < 1) cart[i].qty = 1;
  save();
}

function removeItem(i){
  cart.splice(i, 1);
  save();
}

function clearCart(){
  if(confirm("Clear all items from cart?")){
    cart = [];
    save();
  }
}

function save(){
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}

/* Pass cart to checkout via sessionStorage */
function goCheckout(){
  if(cart.length === 0) return;
  sessionStorage.setItem("checkoutCart", JSON.stringify(cart));
  window.location.href = "checkout.php";
}

renderCart();
</script>

</body>
</html>
