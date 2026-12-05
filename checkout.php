<!DOCTYPE html>
<html>
<head>
<title>Checkout | Fashion Fiesta</title>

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

/* NAV */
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

nav a{
color:white;
text-decoration:none;
font-size:15px;
font-weight:500;
}

nav a:hover{ opacity:0.75; }

/* STEPS */
.steps{
display:flex;
justify-content:center;
align-items:center;
gap:0;
background:white;
padding:18px;
border-bottom:1px solid #f0e0e8;
}

.step{
display:flex;
align-items:center;
gap:7px;
font-size:13px;
color:#bbb;
}

.step.done{ color:#28a745; font-weight:600; }
.step.active{ color:#e91e63; font-weight:700; }

.step-num{
width:24px;
height:24px;
border-radius:50%;
border:2px solid currentColor;
display:flex;
align-items:center;
justify-content:center;
font-size:11px;
font-weight:700;
}

.step-line{
width:50px;
height:2px;
background:#eee;
margin:0 6px;
}

/* LAYOUT */
.page{
max-width:1000px;
margin:35px auto;
padding:0 20px;
display:grid;
grid-template-columns:1fr 340px;
gap:25px;
align-items:start;
}

@media(max-width:768px){
.page{ grid-template-columns:1fr; }
}

/* CARD */
.card{
background:white;
border-radius:15px;
padding:25px 28px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
margin-bottom:20px;
}

.card h3{
color:#e91e63;
font-size:16px;
margin-bottom:18px;
display:flex;
align-items:center;
gap:8px;
}

/* FORM */
.form-row{
display:grid;
grid-template-columns:1fr 1fr;
gap:14px;
}

.form-group{
margin-bottom:14px;
}

.form-group.full{
grid-column:1 / -1;
}

.form-group label{
display:block;
font-size:12px;
font-weight:600;
color:#666;
margin-bottom:5px;
text-transform:uppercase;
letter-spacing:0.4px;
}

.form-group input,
.form-group select,
.form-group textarea{
width:100%;
padding:11px 14px;
border:1.5px solid #ddd;
border-radius:8px;
font-size:14px;
font-family:'Poppins',sans-serif;
transition:border 0.2s;
outline:none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
border-color:#e91e63;
}

/* PAYMENT OPTIONS */
.payment-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:10px;
}

.pay-option input[type=radio]{
display:none;
}

.pay-option label{
display:flex;
align-items:center;
gap:9px;
padding:12px 14px;
border:1.5px solid #ddd;
border-radius:10px;
cursor:pointer;
font-size:13px;
transition:all 0.2s;
}

.pay-option input:checked + label{
border-color:#e91e63;
background:#fff5f8;
font-weight:600;
color:#e91e63;
}

.pay-icon{ font-size:18px; }

#upi-box{
display:none;
margin-top:14px;
}

#upi-box.show{ display:block; }

/* ORDER SUMMARY */
.summary-card{
background:white;
border-radius:15px;
padding:22px 22px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
position:sticky;
top:20px;
}

.summary-card h3{
color:#e91e63;
font-size:15px;
margin-bottom:16px;
}

.order-item{
display:flex;
align-items:center;
gap:11px;
margin-bottom:12px;
}

.order-item img{
width:46px;
height:52px;
object-fit:cover;
border-radius:8px;
border:1px solid #f0e0e8;
}

.order-item .name{
flex:1;
font-size:13px;
font-weight:600;
color:#333;
}

.order-item .qty{
font-size:12px;
color:#999;
}

.order-item .amt{
font-weight:700;
font-size:13px;
color:#e91e63;
white-space:nowrap;
}

.divider{
height:1px;
background:#f5e8ef;
margin:14px 0;
}

.sum-row{
display:flex;
justify-content:space-between;
font-size:13px;
color:#777;
margin-bottom:9px;
}

.sum-row.total{
font-size:16px;
font-weight:700;
color:#333;
border-top:1px solid #f0e0e8;
padding-top:12px;
margin-top:4px;
}

.btn-place{
display:block;
width:100%;
margin-top:18px;
padding:14px;
background:#e91e63;
color:white;
border:none;
border-radius:30px;
font-size:15px;
font-weight:700;
cursor:pointer;
letter-spacing:0.3px;
transition:0.3s;
}

.btn-place:hover{ background:#c2185b; }

.secure{
text-align:center;
font-size:11px;
color:#bbb;
margin-top:10px;
}

/* ERROR */
.error-box{
background:#fff0f0;
border:1px solid #f5c0c0;
border-radius:8px;
padding:12px 16px;
margin-bottom:18px;
color:#c0392b;
font-size:13px;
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

<!-- NAV -->
<nav>
  <h2>Fashion Fiesta 💖</h2>
  <a href="cart.php">← Back to Cart</a>
</nav>

<!-- STEPS -->
<div class="steps">
  <div class="step done">
    <span class="step-num">✓</span> Cart
  </div>
  <div class="step-line"></div>
  <div class="step active">
    <span class="step-num">2</span> Checkout
  </div>
  <div class="step-line"></div>
  <div class="step">
    <span class="step-num">3</span> Confirmation
  </div>
</div>

<div id="emptyRedirect" style="text-align:center;padding:80px 20px;display:none;">
  <h2 style="color:#e91e63;">Cart is empty!</h2>
  <p style="margin:12px 0;">Please add items before checkout.</p>
  <a href="collection.php" style="color:#e91e63;font-weight:600;">Browse Collection</a>
</div>

<div id="checkoutMain">
<form method="POST" action="save_order.php" id="checkoutForm">

<!-- hidden fields filled by JS -->
<input type="hidden" name="product" id="h_product">
<input type="hidden" name="price"   id="h_price">
<input type="hidden" name="quantity" id="h_quantity">
<input type="hidden" name="total"   id="h_total">
<input type="hidden" name="upi_id"  id="h_upi" value="">

<div class="page">

  <!-- LEFT -->
  <div>

    <!-- CONTACT -->
    <div class="card">
      <h3><i class="fas fa-user"></i> Contact Information</h3>
      <div class="form-row">
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="name" placeholder="Tanvi Sharma" required>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" placeholder="tanvi@example.com" required>
        </div>
        <div class="form-group full">
          <label>Mobile Number *</label>
          <input type="text" name="mobile" placeholder="9876543210" maxlength="10" required>
        </div>
      </div>
    </div>

    <!-- ADDRESS -->
    <div class="card">
      <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
      <div class="form-row">
        <div class="form-group full">
          <label>Street Address *</label>
          <input type="text" name="address" placeholder="House No, Street, Area" required>
        </div>
        <div class="form-group">
          <label>City *</label>
          <input type="text" name="city" placeholder="Kolhapur" required>
        </div>
        <div class="form-group">
          <label>PIN Code *</label>
          <input type="text" name="pincode" placeholder="416001" maxlength="6" required>
        </div>
      </div>
    </div>

    <!-- PAYMENT -->
    <div class="card">
      <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
      <div class="payment-grid">

        <div class="pay-option">
          <input type="radio" name="payment_method" id="pay_cod" value="Cash On Delivery" checked>
          <label for="pay_cod">
            <span class="pay-icon">💵</span> Cash on Delivery
          </label>
        </div>

        <div class="pay-option">
          <input type="radio" name="payment_method" id="pay_upi" value="UPI">
          <label for="pay_upi">
            <span class="pay-icon">📱</span> UPI
          </label>
        </div>

      </div>

      <!-- UPI FIELD -->
      <div id="upi-box">
        <div class="form-group" style="margin-top:14px;margin-bottom:0;">
          <label>Enter UPI ID</label>
          <input type="text" id="upi_input" placeholder="yourname@upi">
        </div>
      </div>
    </div>

  </div><!-- /LEFT -->

  <!-- RIGHT: SUMMARY -->
  <div class="summary-card">
    <h3>🛍️ Order Summary</h3>

    <div id="orderItems"><!-- filled by JS --></div>

    <div class="divider"></div>

    <div class="sum-row"><span>Subtotal</span><span>₹<span id="s_sub">0</span></span></div>
    <div class="sum-row"><span>Shipping</span><span>₹50</span></div>
    <div class="sum-row total"><span>Total Payable</span><span>₹<span id="s_total">0</span></span></div>

    <button type="submit" class="btn-place" id="placeBtn">
      🎉 Place Order
    </button>
    <div class="secure">🔒 100% Secure Checkout</div>
  </div>

</div><!-- /page grid -->
</form>
</div><!-- /checkoutMain -->

<footer>© <?php echo date("Y"); ?> Fashion Fiesta Boutique</footer>

<script>
const SHIPPING = 50;

/* Load cart from sessionStorage (set by cart.php) */
let cart = JSON.parse(sessionStorage.getItem("checkoutCart") || "null")
        || JSON.parse(localStorage.getItem("cart") || "[]");

if(cart.length === 0){
  document.getElementById("checkoutMain").style.display = "none";
  document.getElementById("emptyRedirect").style.display = "block";
}

/* Build order summary */
function buildSummary(){
  let html = "";
  let subtotal = 0;

  cart.forEach(item => {
    const amt = item.price * item.qty;
    subtotal += amt;
    html += `
    <div class="order-item">
      <img src="${item.img}" onerror="this.src='images/default.jpg'" alt="${item.name}">
      <div>
        <div class="name">${item.name}</div>
        <div class="qty">Qty: ${item.qty}</div>
      </div>
      <div class="amt">₹${amt.toLocaleString()}</div>
    </div>`;
  });

  document.getElementById("orderItems").innerHTML = html;
  document.getElementById("s_sub").innerText   = subtotal.toLocaleString();
  document.getElementById("s_total").innerText = (subtotal + SHIPPING).toLocaleString();

  /* Fill hidden fields for save_order.php */
  const names  = cart.map(i => i.name + " x" + i.qty).join(", ");
  const totalQty = cart.reduce((s,i) => s + i.qty, 0);

  document.getElementById("h_product").value  = names;
  document.getElementById("h_price").value    = subtotal;
  document.getElementById("h_quantity").value = totalQty;
  document.getElementById("h_total").value    = subtotal + SHIPPING;
}

buildSummary();

/* Show/hide UPI field */
document.querySelectorAll('input[name="payment_method"]').forEach(r => {
  r.addEventListener('change', () => {
    const upiBox = document.getElementById("upi-box");
    if(r.value === "UPI" && r.checked){
      upiBox.classList.add("show");
    } else {
      upiBox.classList.remove("show");
    }
  });
});

/* On submit — copy UPI value to hidden field, clear cart */
document.getElementById("checkoutForm").addEventListener("submit", function(e){
  const pm = document.querySelector('input[name="payment_method"]:checked').value;

  if(pm === "UPI"){
    const uid = document.getElementById("upi_input").value.trim();
    if(uid === ""){
      e.preventDefault();
      alert("Please enter your UPI ID!");
      return;
    }
    document.getElementById("h_upi").value = uid;
  }

  /* Clear cart after successful form submit */
  localStorage.removeItem("cart");
  sessionStorage.removeItem("checkoutCart");
});
</script>

</body>
</html>
